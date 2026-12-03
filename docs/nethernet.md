# NetherNet

Starting with Minecraft: Bedrock Edition **1.26.60**, clients connect over **NetherNet** — a WebRTC-based
transport that replaces RakNet/UDP. TodiumX implements it with
[`axolotl-pm/nethernet`](https://github.com/axolotl-pm/NetherNet), a PHP NetherNet implementation built on the
[`ext-webrtc`](https://github.com/axolotl-pm/ext-webrtc) extension (bindings for
[libdatachannel](https://github.com/paullouisageneau/libdatachannel)).

Everything runs **inside the server process**: the HTTP signaling server, the WebRTC peer connections and the
data channels. There is no Node.js agent, no sidecar and nothing extra to start — when `nethernet.yml` is
enabled and `ext-webrtc` is loaded, the transport comes up with the server and shuts down with it.

```
┌────────────┐   HTTP(S) signaling    ┌──────────────────────────────────────┐
│ Minecraft  │ ─────────────────────► │ TodiumX + axolotl-pm/nethernet       │
│ client     │ ◄───────────────────── │ (ext-webrtc → libdatachannel)        │
└────────────┘   SDP answer           │   signaling · identity · WebRTC      │
      ▲                                └──────────────────────────────────────┘
      │            WebRTC (ICE + DTLS + SCTP data channels)
      └────────────────────────────────────────────────────────────────────────┘
```

Game traffic is the same Minecraft batch RakNet carries, so it is fed into a normal `NetworkSession`; plugins
and worlds do not need to know which transport a player used.

## Requirements

* PHP 8.1+ (64-bit) with `ext-webrtc` and `ext-sockets`
* `axolotl-pm/nethernet` (installed by Composer — already in `composer.json`)

If `ext-webrtc` is not loaded, TodiumX logs a warning and starts without NetherNet; the server is otherwise
unaffected. NetherNet does not replace RakNet: both transports can coexist.

## Configuration

`nethernet.yml` is created in the server data directory on first start:

```yaml
enabled: false

signaling:
  bind: "0.0.0.0"
  port: 19132          # 0 = use server-port from server.properties
  max-connections: 256
  tls:
    certificate: ""
    key: ""
    passphrase: ""
  reverse-proxy:
    enabled: false
    header: "X-Forwarded-For"
    trusted-ips: []

identity:
  key-file: "nethernet.key"   # generated on first start; keep it stable
  domain: ""                  # empty = MOTD without formatting codes

webrtc:
  advertise-addresses: []     # public IPs to announce (needed behind 1:1 NAT)
  port-range: []              # e.g. [19132, 19140]
  ice-udp-mux: false
  mtu: 1200
  gathering-timeout: 15
  ice-servers: []             # [{type: stun|turn, host, port, username, password}]

lan:
  enabled: true
  network-id: 0               # 0 = random; set a non-zero value to keep it stable
  port: 7551
```

### Identity key

Clients pin the operator's public key (Trust On First Use) the first time they connect over plaintext HTTP.
The key is generated on first start into `nethernet.key` (mode `0600`). **Do not delete or replace it**, or
every returning player will be asked to trust the server again. The key is logged at startup and exposed via
`Server::getNetherNetInterface()->getIdentity()`.

Over HTTPS the client trusts the TLS certificate instead and never shows the pin dialog — this is the
recommended setup for public servers. Configure `signaling.tls` to terminate TLS in-process, or keep plain HTTP
and put a reverse proxy in front (enable `reverse-proxy` and list only the proxy addresses in `trusted-ips`).

## Ports

| Protocol | Port | Purpose |
| --- | --- | --- |
| TCP | `signaling.port` (default 19132) | HTTP/HTTPS signaling (`/v1/join`) |
| UDP | **one port per player**, from `webrtc.port-range` | WebRTC game traffic |
| UDP | 7551 | LAN discovery (optional) |
| UDP/TCP | 3478 / 5349 | Outbound STUN/TURN, if configured |

If `port-range` is empty and `ice-udp-mux` is off, the OS picks a random ephemeral UDP port per session — you
would have to open the whole ephemeral range. Set `port-range` (e.g. `[19132, 19140]`) and open those ports,
or enable `ice-udp-mux: true` with a single port so all connections share one socket.

## Behind NAT / cloud VMs

Cloud instances and home routers bind to private addresses. List the public IP in
`advertise-addresses` so it is announced to clients; port forwarding must be 1:1 (no external-to-internal port
translation). For players on restrictive networks, configure a STUN server, or a TURN server as a relay
(TURN cannot be combined with `ice-udp-mux`).

## Differences from the previous implementation

Earlier builds of this fork shipped a Node.js WebRTC agent plus a PHP bridge. That approach required starting
and supervising an extra process. It has been replaced by `axolotl-pm/nethernet`, which performs the same work
in PHP on top of `ext-webrtc`:

| | Node agent (removed) | axolotl-pm/nethernet (current) |
| --- | --- | --- |
| Process model | Extra Node.js process, restarted on crash | In-process, tied to the server lifecycle |
| Signaling | Custom PHP HTTP server + JSON bridge | Library `HttpSignaling` / `LanSignaling` |
| WebRTC stack | `node-datachannel` | `libdatachannel` via `ext-webrtc` |
| Extras | — | LAN discovery, TLS, reverse-proxy support, address blocking, bandwidth limits |

## Security

* The identity assertion (`a=identity`) is produced with a long-lived P-384 key; client assertions are verified
  by the library's `AssertionIdentityVerifier`.
* Signaling connections and negotiations are bounded (`max-connections`, negotiation limits, gather/channel
  timeouts) and abusive addresses can be blocked.
* TLS is supported directly and via reverse proxies; forwarded headers are only honoured from trusted proxies.

## Troubleshooting

| Symptom | Likely cause |
| --- | --- |
| `NetherNet has been skipped` at startup | `ext-webrtc` is not loaded or `axolotl-pm/nethernet` is missing |
| `GET /v1/join` returns 404 | Signaling disabled, firewall/proxy, or wrong port |
| Client reaches signaling then times out | UDP ports blocked or unreachable; set `port-range`/`advertise-addresses` |
| Players always see a trust dialog | `nethernet.key` changed, or signaling is plain HTTP |
| Join fails after ~15 s | Unreachable STUN/TURN server stalls candidate gathering; remove it or fix connectivity |
