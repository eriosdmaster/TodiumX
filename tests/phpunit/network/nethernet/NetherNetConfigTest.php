<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\network\nethernet;

use PHPUnit\Framework\TestCase;
use pocketmine\utils\Filesystem;
use pocketmine\utils\Config;
use function is_dir;
use function mkdir;
use function sys_get_temp_dir;
use function uniqid;

class NetherNetConfigTest extends TestCase{
	private string $tmpDir;

	protected function setUp() : void{
		$this->tmpDir = sys_get_temp_dir() . "/todiumx_nethernet_" . uniqid("", true);
		mkdir($this->tmpDir, 0777, true);
	}

	protected function tearDown() : void{
		if(is_dir($this->tmpDir)){
			Filesystem::recursiveUnlink($this->tmpDir);
		}
	}

	public function testDefaultConfigurationIsCreated() : void{
		$config = NetherNetConfig::loadOrCreate($this->tmpDir);

		self::assertFileExists($this->tmpDir . "/" . NetherNetConfig::FILE_NAME);
		self::assertFalse($config->isEnabled());
		self::assertSame("0.0.0.0", $config->getSignalingBind());
		self::assertSame(19132, $config->getSignalingPort());
		self::assertSame(1200, $config->getMtu());
		self::assertTrue($config->isLanEnabled());
		self::assertFalse($config->isIceUdpMuxEnabled());
		self::assertNull($config->getPortRange());
		self::assertSame([], $config->getIceServers());
		self::assertSame([], $config->getAdvertiseAddresses());
		self::assertSame("nethernet.key", $config->getKeyFile());
	}

	public function testValuesAreParsed() : void{
		$yaml = <<<YAML
enabled: true
signaling:
  bind: "127.0.0.1"
  port: 0
  max-connections: 32
  tls:
    certificate: "certs/cert.pem"
    key: "certs/key.pem"
    passphrase: "secret"
  reverse-proxy:
    enabled: true
    header: "CF-Connecting-IP"
    trusted-ips:
      - "127.0.0.1"
      - "10.0.0.0/8"
identity:
  key-file: "custom.key"
  domain: "play.example.com"
webrtc:
  advertise-addresses:
    - "203.0.113.10"
  port-range: [19140, 19132]
  ice-udp-mux: true
  mtu: 1400
  gathering-timeout: 8
  ice-servers:
    - type: stun
      host: stun.example.com
      port: 3478
    - type: turn
      host: turn.example.com
      port: 3478
      username: user
      password: pass
lan:
  enabled: false
  network-id: 123456789
  port: 7552
YAML;
		Filesystem::safeFilePutContents($this->tmpDir . "/" . NetherNetConfig::FILE_NAME, $yaml);
		$config = NetherNetConfig::loadOrCreate($this->tmpDir);

		self::assertTrue($config->isEnabled());
		self::assertSame("127.0.0.1", $config->getSignalingBind());
		self::assertSame(0, $config->getSignalingPort());
		self::assertSame(32, $config->getSignalingMaxConnections());
		self::assertSame("certs/cert.pem", $config->getTlsCertificate());
		self::assertSame("certs/key.pem", $config->getTlsKey());
		self::assertSame("secret", $config->getTlsPassphrase());
		self::assertTrue($config->isReverseProxyEnabled());
		self::assertSame("CF-Connecting-IP", $config->getReverseProxyHeader());
		self::assertSame(["127.0.0.1", "10.0.0.0/8"], $config->getReverseProxyTrustedIps());
		self::assertSame("custom.key", $config->getKeyFile());
		self::assertSame("play.example.com", $config->getIdentityDomain());
		self::assertSame(["203.0.113.10"], $config->getAdvertiseAddresses());
		self::assertSame([19132, 19140], $config->getPortRange());
		self::assertTrue($config->isIceUdpMuxEnabled());
		self::assertSame(1400, $config->getMtu());
		self::assertEqualsWithDelta(8.0, $config->getGatheringTimeout(), 0.0001);
		self::assertFalse($config->isLanEnabled());
		self::assertSame(123456789, $config->getLanNetworkId());
		self::assertSame(7552, $config->getLanPort());

		$iceServers = $config->getIceServers();
		self::assertCount(2, $iceServers);
		self::assertSame("stun", $iceServers[0]["type"]);
		self::assertSame("stun.example.com", $iceServers[0]["host"]);
		self::assertSame("turn", $iceServers[1]["type"]);
		self::assertSame("user", $iceServers[1]["username"]);
	}

	public function testInvalidIceServerEntriesAreSkipped() : void{
		$yaml = <<<YAML
webrtc:
  ice-servers:
    - type: quic
      host: bad.example.com
      port: 1234
    - type: stun
      host: stun.example.com
YAML;
		Filesystem::safeFilePutContents($this->tmpDir . "/" . NetherNetConfig::FILE_NAME, $yaml);
		$config = NetherNetConfig::loadOrCreate($this->tmpDir);

		$iceServers = $config->getIceServers();
		self::assertCount(1, $iceServers);
		self::assertSame("stun", $iceServers[0]["type"]);
		self::assertSame(3478, $iceServers[0]["port"]);
	}
}
