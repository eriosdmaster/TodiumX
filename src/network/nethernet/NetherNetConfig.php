<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\network\nethernet;

use pocketmine\utils\Config;
use Symfony\Component\Filesystem\Path;
use function copy;
use function count;
use function file_exists;
use function is_array;
use function is_bool;
use function is_float;
use function is_int;
use function is_string;
use function max;
use function min;

/**
 * Configuration for the NetherNet transport, read from `nethernet.yml` in the server data directory.
 *
 * NetherNet itself is provided by `axolotl-pm/nethernet`, a PHP implementation built on the `ext-webrtc`
 * (libdatachannel) extension, so no external process is needed: the signaling server and the WebRTC transport run
 * inside the server process.
 */
final class NetherNetConfig{
	public const FILE_NAME = "nethernet.yml";

	private bool $enabled = false;

	private string $signalingBind = "0.0.0.0";
	private int $signalingPort = 19132;
	private int $signalingMaxConnections = 256;
	private ?string $tlsCertificate = null;
	private ?string $tlsKey = null;
	private ?string $tlsPassphrase = null;
	private bool $reverseProxyEnabled = false;
	private string $reverseProxyHeader = "X-Forwarded-For";
	/** @var list<string> */
	private array $reverseProxyTrustedIps = [];

	private string $keyFile = "nethernet.key";
	private string $identityDomain = "";

	/** @var list<string> */
	private array $advertiseAddresses = [];
	/** @var array{int, int}|null */
	private ?array $portRange = null;
	private bool $iceUdpMux = false;
	private int $mtu = 1200;
	private float $gatheringTimeout = 15.0;
	/** @var list<array{type: string, host: string, port: int, username: ?string, password: ?string}> */
	private array $iceServers = [];

	private bool $lanEnabled = true;
	private int $lanNetworkId = 0;
	private int $lanPort = 7551;

	private function __construct(){}

	/**
	 * Loads the configuration, creating the default file if it does not exist yet.
	 */
	public static function loadOrCreate(string $dataPath) : self{
		$path = Path::join($dataPath, self::FILE_NAME);
		if(!file_exists($path)){
			$default = Path::join(\pocketmine\RESOURCE_PATH, self::FILE_NAME);
			if(file_exists($default)){
				copy($default, $path);
			}
		}
		$config = new Config($path, Config::YAML, []);
		$result = new self();
		$result->enabled = (bool) $config->get("enabled", false);

		$signaling = $config->get("signaling", []);
		if(is_array($signaling)){
			$bind = $signaling["bind"] ?? null;
			if(is_string($bind) && $bind !== ""){
				$result->signalingBind = $bind;
			}
			$port = $signaling["port"] ?? null;
			if(is_int($port) && $port >= 0 && $port <= 65535){
				$result->signalingPort = $port;
			}
			$max = $signaling["max-connections"] ?? null;
			if(is_int($max) && $max > 0){
				$result->signalingMaxConnections = $max;
			}

			$tls = $signaling["tls"] ?? null;
			if(is_array($tls)){
				$certificate = $tls["certificate"] ?? null;
				if(is_string($certificate) && $certificate !== ""){
					$result->tlsCertificate = $certificate;
				}
				$key = $tls["key"] ?? null;
				if(is_string($key) && $key !== ""){
					$result->tlsKey = $key;
				}
				$passphrase = $tls["passphrase"] ?? null;
				if(is_string($passphrase) && $passphrase !== ""){
					$result->tlsPassphrase = $passphrase;
				}
			}

			$reverseProxy = $signaling["reverse-proxy"] ?? null;
			if(is_array($reverseProxy)){
				$result->reverseProxyEnabled = (bool) ($reverseProxy["enabled"] ?? false);
				$header = $reverseProxy["header"] ?? null;
				if(is_string($header) && $header !== ""){
					$result->reverseProxyHeader = $header;
				}
				$trusted = $reverseProxy["trusted-ips"] ?? null;
				if(is_array($trusted)){
					foreach($trusted as $entry){
						if(is_string($entry) && $entry !== ""){
							$result->reverseProxyTrustedIps[] = $entry;
						}
					}
				}
			}
		}

		$identity = $config->get("identity", []);
		if(is_array($identity)){
			$keyFile = $identity["key-file"] ?? null;
			if(is_string($keyFile) && $keyFile !== ""){
				$result->keyFile = $keyFile;
			}
			$domain = $identity["domain"] ?? null;
			if(is_string($domain)){
				$result->identityDomain = $domain;
			}
		}

		$webrtc = $config->get("webrtc", []);
		if(is_array($webrtc)){
			$addresses = $webrtc["advertise-addresses"] ?? null;
			if(is_array($addresses)){
				foreach($addresses as $address){
					if(is_string($address) && $address !== ""){
						$result->advertiseAddresses[] = $address;
					}
				}
			}

			$range = $webrtc["port-range"] ?? null;
			if(is_array($range) && count($range) === 2 && is_int($range[0]) && is_int($range[1])){
				$begin = max(1, min(65535, $range[0]));
				$end = max(1, min(65535, $range[1]));
				if($begin > $end){
					[$begin, $end] = [$end, $begin];
				}
				$result->portRange = [$begin, $end];
			}

			$mux = $webrtc["ice-udp-mux"] ?? null;
			if(is_bool($mux)){
				$result->iceUdpMux = $mux;
			}

			$mtu = $webrtc["mtu"] ?? null;
			if(is_int($mtu)){
				$result->mtu = $mtu;
			}

			$timeout = $webrtc["gathering-timeout"] ?? null;
			if(is_int($timeout) || is_float($timeout)){
				$result->gatheringTimeout = (float) $timeout;
			}

			$servers = $webrtc["ice-servers"] ?? null;
			if(is_array($servers)){
				foreach($servers as $server){
					if(!is_array($server)){
						continue;
					}
					$type = $server["type"] ?? null;
					$host = $server["host"] ?? null;
					$port = $server["port"] ?? 3478;
					if(!is_string($type) || !is_string($host) || $host === "" || !is_int($port)){
						continue;
					}
					$type = strtolower($type);
					if($type !== "stun" && $type !== "turn"){
						continue;
					}
					$result->iceServers[] = [
						"type" => $type,
						"host" => $host,
						"port" => $port,
						"username" => is_string($server["username"] ?? null) ? $server["username"] : null,
						"password" => is_string($server["password"] ?? null) ? $server["password"] : null,
					];
				}
			}
		}

		$lan = $config->get("lan", []);
		if(is_array($lan)){
			$lanEnabled = $lan["enabled"] ?? null;
			if(is_bool($lanEnabled)){
				$result->lanEnabled = $lanEnabled;
			}
			$networkId = $lan["network-id"] ?? null;
			if(is_int($networkId) && $networkId !== 0){
				$result->lanNetworkId = $networkId;
			}
			$lanPort = $lan["port"] ?? null;
			if(is_int($lanPort) && $lanPort > 0 && $lanPort <= 65535){
				$result->lanPort = $lanPort;
			}
		}

		return $result;
	}

	public function isEnabled() : bool{ return $this->enabled; }

	public function getSignalingBind() : string{ return $this->signalingBind; }

	public function getSignalingPort() : int{ return $this->signalingPort; }

	public function getSignalingMaxConnections() : int{ return $this->signalingMaxConnections; }

	public function getTlsCertificate() : ?string{ return $this->tlsCertificate; }

	public function getTlsKey() : ?string{ return $this->tlsKey; }

	public function getTlsPassphrase() : ?string{ return $this->tlsPassphrase; }

	public function isReverseProxyEnabled() : bool{ return $this->reverseProxyEnabled; }

	public function getReverseProxyHeader() : string{ return $this->reverseProxyHeader; }

	/**
	 * @return list<string>
	 */
	public function getReverseProxyTrustedIps() : array{ return $this->reverseProxyTrustedIps; }

	public function getKeyFile() : string{ return $this->keyFile; }

	public function getIdentityDomain() : string{ return $this->identityDomain; }

	/**
	 * @return list<string>
	 */
	public function getAdvertiseAddresses() : array{ return $this->advertiseAddresses; }

	/**
	 * @return array{int, int}|null
	 */
	public function getPortRange() : ?array{ return $this->portRange; }

	public function isIceUdpMuxEnabled() : bool{ return $this->iceUdpMux; }

	public function getMtu() : int{ return $this->mtu; }

	public function getGatheringTimeout() : float{ return $this->gatheringTimeout; }

	/**
	 * @return list<array{type: string, host: string, port: int, username: ?string, password: ?string}>
	 */
	public function getIceServers() : array{ return $this->iceServers; }

	public function isLanEnabled() : bool{ return $this->lanEnabled; }

	/**
	 * The 64-bit network ID advertised for LAN discovery. A value of 0 means "not configured"; the interface
	 * generates a random one at startup in that case.
	 */
	public function getLanNetworkId() : int{ return $this->lanNetworkId; }

	public function getLanPort() : int{ return $this->lanPort; }

	public function setLanNetworkId(int $networkId) : void{ $this->lanNetworkId = $networkId; }
}
