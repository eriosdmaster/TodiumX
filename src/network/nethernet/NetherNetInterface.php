<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\network\nethernet;

use pmmp\webrtc\IceServer;
use pocketmine\nethernet\identity\PeerIdentity;
use pocketmine\nethernet\identity\SelfSignedIdentityProvider;
use pocketmine\nethernet\identity\ServerIdentity;
use pocketmine\nethernet\info\GameType;
use pocketmine\nethernet\info\MutableServerInfoProvider;
use pocketmine\nethernet\info\ServerInfo;
use pocketmine\nethernet\protocol\DisconnectReason;
use pocketmine\nethernet\protocol\Reliability;
use pocketmine\nethernet\server\NetherNetServer;
use pocketmine\nethernet\server\ServerConfiguration;
use pocketmine\nethernet\server\ServerEventListener;
use pocketmine\nethernet\signaling\http\HttpSignaling;
use pocketmine\nethernet\signaling\http\ReverseProxy;
use pocketmine\nethernet\signaling\http\TlsConfiguration;
use pocketmine\nethernet\signaling\lan\LanSignaling;
use pocketmine\nethernet\transport\webrtc\WebRtcTransportFactory;
use pocketmine\nethernet\utils\InternetAddress;
use pocketmine\network\mcpe\compression\ZlibCompressor;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\PacketPool;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\StandardEntityEventBroadcaster;
use pocketmine\network\mcpe\StandardPacketBroadcaster;
use pocketmine\network\Network;
use pocketmine\network\NetworkInterface;
use pocketmine\network\PacketHandlingException;
use pocketmine\player\GameMode;
use pocketmine\Server;
use Symfony\Component\Filesystem\Path;
use function chmod;
use function class_exists;
use function count;
use function extension_loaded;
use function file_exists;
use function file_get_contents;
use function file_put_contents;
use function preg_replace;
use function random_int;
use function substr;
use function trim;

/**
 * NetherNet transport interface.
 *
 * NetherNet carries Minecraft game packets over WebRTC data channels instead of RakNet/UDP. The transport itself is
 * implemented by `axolotl-pm/nethernet`, a PHP library built on the `ext-webrtc` (libdatachannel) extension, so the
 * signaling server and the WebRTC stack run inside this process — no external agent or Node.js runtime is needed.
 *
 * When `ext-webrtc` is not available, NetherNet is skipped with a warning and the server keeps running on the other
 * transports.
 */
final class NetherNetInterface implements NetworkInterface, ServerEventListener{
	private ?NetherNetServer $netherNetServer = null;
	private ?ServerIdentity $identity = null;
	private MutableServerInfoProvider $infoProvider;
	private StandardPacketBroadcaster $packetBroadcaster;
	private StandardEntityEventBroadcaster $entityEventBroadcaster;
	private TypeConverter $typeConverter;

	/** @var array<int, NetworkSession> */
	private array $sessions = [];

	private ?string $name = null;
	private int $infoUpdateCounter = 0;
	private bool $started = false;

	public function __construct(
		private readonly Server $server,
		private readonly Network $network,
		private readonly NetherNetConfig $config,
		private readonly \Logger $logger
	){}

	public function setName(string $name) : void{
		$this->name = $name;
	}

	public function getName() : string{
		return $this->name ?? "nethernet";
	}

	public function getNetherNetServer() : ?NetherNetServer{
		return $this->netherNetServer;
	}

	public function getIdentity() : ?ServerIdentity{
		return $this->identity;
	}

	/**
	 * @return array<int, NetworkSession>
	 */
	public function getSessions() : array{
		return $this->sessions;
	}

	public function start() : void{
		if(!class_exists(NetherNetServer::class)){
			$this->logger->warning("NetherNet is enabled, but axolotl-pm/nethernet is not installed. Run: composer require axolotl-pm/nethernet");
			return;
		}
		if(!extension_loaded("webrtc")){
			$this->logger->warning("NetherNet is enabled, but the ext-webrtc extension is not loaded. NetherNet has been skipped; install ext-webrtc (https://github.com/axolotl-pm/ext-webrtc) to enable it.");
			return;
		}

		try{
			$this->identity = $this->loadIdentity();
			$this->packetBroadcaster = new StandardPacketBroadcaster($this->server);
			$this->typeConverter = TypeConverter::getInstance();
			$this->entityEventBroadcaster = new StandardEntityEventBroadcaster($this->packetBroadcaster, $this->typeConverter);
			$this->infoProvider = new MutableServerInfoProvider($this->buildServerInfo());

			$configuration = new ServerConfiguration(
				identityProvider: new SelfSignedIdentityProvider($this->identity, $this->resolveIdentityDomain()),
				logger: $this->logger,
				transportFactory: $this->createTransportFactory(),
				gatheringTimeout: $this->config->getGatheringTimeout(),
				advertisedAddresses: $this->config->getAdvertiseAddresses() === [] ? null : $this->config->getAdvertiseAddresses()
			);

			$this->netherNetServer = NetherNetServer::create($configuration, $this);

			$signalingPort = $this->config->getSignalingPort();
			if($signalingPort === 0){
				$signalingPort = $this->server->getPort();
			}
			$this->netherNetServer->addSignaling(new HttpSignaling(
				new InternetAddress($this->config->getSignalingBind(), $signalingPort, 4),
				$this->createTlsConfiguration(),
				$this->infoProvider,
				$this->createReverseProxy(),
				$this->config->getSignalingMaxConnections()
			));

			if($this->config->isLanEnabled()){
				$networkId = $this->config->getLanNetworkId();
				if($networkId === 0){
					$networkId = random_int(1, PHP_INT_MAX);
					$this->config->setLanNetworkId($networkId);
				}
				$this->netherNetServer->addSignaling(new LanSignaling(
					$this->infoProvider,
					$networkId,
					new InternetAddress("0.0.0.0", $this->config->getLanPort(), 4)
				), optional: true);
			}

			$this->netherNetServer->start();
			$this->started = true;
			$this->logger->info("NetherNet enabled on TCP " . $this->config->getSignalingBind() . ":" . $signalingPort . " (WebRTC via ext-webrtc, in-process)");
		}catch(\Throwable $e){
			$this->logger->error("Could not start NetherNet: " . $e->getMessage());
			$this->netherNetServer?->shutdown();
			$this->netherNetServer = null;
			$this->started = false;
		}
	}

	/**
	 * @throws \RuntimeException
	 */
	private function loadIdentity() : ServerIdentity{
		$keyFile = Path::join($this->server->getDataPath(), $this->config->getKeyFile());
		if(file_exists($keyFile)){
			$pem = file_get_contents($keyFile);
			if($pem === false){
				throw new \RuntimeException("Could not read NetherNet identity key file $keyFile");
			}
			return ServerIdentity::fromPrivateKeyPem($pem);
		}

		$identity = ServerIdentity::generate();
		$pem = $identity->exportPrivateKeyPem();
		if(file_put_contents($keyFile, $pem) === false){
			throw new \RuntimeException("Could not write NetherNet identity key file $keyFile");
		}
		@chmod($keyFile, 0600);
		$this->logger->info("Generated a new NetherNet identity key at $keyFile; keep it stable or players will be asked to trust the server again");
		return $identity;
	}

	private function resolveIdentityDomain() : string{
		$domain = $this->config->getIdentityDomain();
		if($domain !== ""){
			return $domain;
		}
		//fall back to the MOTD without formatting codes
		$motd = $this->server->getMotd();
		$plain = preg_replace('/§[0-9a-fk-or]/i', "", $motd) ?? $motd;
		$plain = trim($plain);
		return $plain === "" ? "TodiumX" : $plain;
	}

	/**
	 * @throws \InvalidArgumentException
	 */
	private function createTransportFactory() : WebRtcTransportFactory{
		$iceServers = [];
		foreach($this->config->getIceServers() as $server){
			if($server["type"] === "turn"){
				$iceServers[] = IceServer::turn(
					$server["host"],
					$server["port"],
					$server["username"] ?? "",
					$server["password"] ?? ""
				);
			}else{
				$iceServers[] = IceServer::stun($server["host"], $server["port"]);
			}
		}

		$range = $this->config->getPortRange();
		return new WebRtcTransportFactory(
			iceServers: $iceServers,
			portRangeBegin: $range[0] ?? null,
			portRangeEnd: $range[1] ?? null,
			iceUdpMuxEnabled: $this->config->isIceUdpMuxEnabled(),
			mtu: $this->config->getMtu()
		);
	}

	private function createTlsConfiguration() : ?TlsConfiguration{
		$certificate = $this->config->getTlsCertificate();
		if($certificate === null){
			return null;
		}
		return new TlsConfiguration(
			$this->resolveDataPath($certificate),
			$this->config->getTlsKey() === null ? null : $this->resolveDataPath($this->config->getTlsKey()),
			$this->config->getTlsPassphrase()
		);
	}

	private function createReverseProxy() : ?ReverseProxy{
		if(!$this->config->isReverseProxyEnabled()){
			return null;
		}
		$trusted = $this->config->getReverseProxyTrustedIps();
		if(count($trusted) === 0){
			$this->logger->warning("NetherNet reverse proxy support is enabled but no trusted IPs are configured; ignoring forwarded headers");
			return null;
		}
		return new ReverseProxy($this->config->getReverseProxyHeader(), $trusted);
	}

	private function resolveDataPath(string $path) : string{
		return Path::isAbsolute($path) ? $path : Path::join($this->server->getDataPath(), $path);
	}

	private function buildServerInfo() : ServerInfo{
		$world = $this->server->getWorldManager()->getDefaultWorld();
		return new ServerInfo(
			serverName: $this->server->getMotd(),
			protocol: ProtocolInfo::CURRENT_PROTOCOL,
			gameVersion: ProtocolInfo::MINECRAFT_VERSION_NETWORK,
			levelName: $world?->getDisplayName() ?? "",
			gameType: match($this->server->getGamemode()){
				GameMode::CREATIVE => GameType::CREATIVE,
				GameMode::ADVENTURE => GameType::ADVENTURE,
				default => GameType::SURVIVAL
			},
			playerCount: count($this->server->getOnlinePlayers()),
			maxPlayerCount: $this->server->getMaxPlayers()
		);
	}

	public function tick() : void{
		if(!$this->started || $this->netherNetServer === null){
			return;
		}
		//refresh player counts about once a second
		if(++$this->infoUpdateCounter >= 20){
			$this->infoUpdateCounter = 0;
			$this->infoProvider->setServerInfo($this->buildServerInfo());
		}
		$this->netherNetServer->tick();
	}

	public function onSessionOpen(int $sessionId, string $networkId, InternetAddress $address, ?string $clientAddress, ?PeerIdentity $identity) : void{
		$session = new NetworkSession(
			$this->server,
			$this->network->getSessionManager(),
			PacketPool::getInstance(),
			new NetherNetPacketSender($this->netherNetServer, $sessionId),
			$this->packetBroadcaster,
			$this->entityEventBroadcaster,
			ZlibCompressor::getInstance(),
			$this->typeConverter,
			$clientAddress ?? $address->ip,
			$address->port
		);
		$this->sessions[$sessionId] = $session;
		$this->logger->info("NetherNet session $sessionId opened for network id $networkId (" . ($clientAddress ?? $address->ip) . ")");
	}

	public function onSessionClose(int $sessionId, DisconnectReason $reason) : void{
		$session = $this->sessions[$sessionId] ?? null;
		if($session === null){
			return;
		}
		unset($this->sessions[$sessionId]);
		$session->onClientDisconnect("NetherNet: " . $reason->getMessage());
	}

	public function canAcceptPackets() : bool{
		return true;
	}

	public function onPacketReceive(int $sessionId, string $payload, Reliability $reliability) : void{
		$session = $this->sessions[$sessionId] ?? null;
		if($session === null){
			return;
		}
		//the client sends the same RakNet game packet, prefixed with 0xfe
		if($payload !== "" && $payload[0] === "\xfe"){
			$payload = substr($payload, 1);
		}
		if($payload === ""){
			return;
		}
		try{
			$session->handleEncoded($payload);
		}catch(PacketHandlingException $e){
			$session->disconnectWithError(reason: "Bad packet: " . $e->getMessage());
		}
	}

	public function onPacketAck(int $sessionId, int $receiptId) : void{
		//no-op: the session manager handles receipts
	}

	public function onBandwidthStatsUpdate(int $bytesSentDiff, int $bytesReceivedDiff) : void{
		//no-op
	}

	public function onPingMeasure(int $sessionId, int $pingMs) : void{
		//no-op
	}

	public function shutdown() : void{
		if($this->netherNetServer !== null){
			foreach($this->sessions as $sessionId => $session){
				$this->netherNetServer->closeSession($sessionId, DisconnectReason::SERVER_SHUTDOWN);
				$session->onClientDisconnect("Server shut down");
				unset($this->sessions[$sessionId]);
			}
			$this->netherNetServer->shutdown();
			$this->netherNetServer = null;
		}
		$this->started = false;
	}
}
