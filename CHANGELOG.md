# Changelog

## [0.1.0](https://github.com/getmilpa/mcp-server/compare/v0.7.3...v0.1.0) (2026-12-19)


### ⚠ BREAKING CHANGES

* mcp.request (interceptable) / mcp.responded events
* notification null-signal, never-throw envelopes, protocol 2025-06-18

### Features

* declare every event this package dispatches to the dispatcher ([#21](https://github.com/getmilpa/mcp-server/issues/21)) ([8714c1d](https://github.com/getmilpa/mcp-server/commit/8714c1db3f4f7d116ea6c164da41d4b78816137c))
* mcp.request (interceptable) / mcp.responded events ([feaf192](https://github.com/getmilpa/mcp-server/commit/feaf192102f732eb68b4814b85549f073c0f1d44))
* milpa/mcp-server initial public release ([e6ef8d6](https://github.com/getmilpa/mcp-server/commit/e6ef8d6b7a05bf212ca612b231de7c72b36b9ec0))
* name the events holder in the manifest so a host reads them without constructing anything ([#23](https://github.com/getmilpa/mcp-server/issues/23)) ([9d5d963](https://github.com/getmilpa/mcp-server/commit/9d5d963c3d37ff93f96f61eb6dbd93a602f1fff0))
* notification null-signal, never-throw envelopes, protocol 2025-06-18 ([15b2198](https://github.com/getmilpa/mcp-server/commit/15b2198349157925d3f36515107cc6d747cd8277))
* require milpa/tool-runtime ^0.9 ([f35908e](https://github.com/getmilpa/mcp-server/commit/f35908e73fe9e3043916aaf5f8fe003bf0383984))


### Bug Fixes

* accept milpa/tool-runtime ^0.5 || ^0.6 ([131eefb](https://github.com/getmilpa/mcp-server/commit/131eefb512d7aa6c3d5cfbccfc1f44aee567c223))
* **capability:** declara el contrato de cada id que provee ([0c2a26f](https://github.com/getmilpa/mcp-server/commit/0c2a26fc2d62806d92c1f0038173671a9b357e66))
* catch up with the family's published versions ([42f5f95](https://github.com/getmilpa/mcp-server/commit/42f5f95149fb9f1983a3de38f57b1ee9f3d835c5))
* **composer:** declarar type milpa-capability para que el paquete sea descubrible por lo que es ([fd53740](https://github.com/getmilpa/mcp-server/commit/fd537403c59e821d75bc10be86559fb333402287))
* **deps:** el pin de milpa/core acepta la linea 0.7 ([5cd325d](https://github.com/getmilpa/mcp-server/commit/5cd325d126f03473d89a63d6225c073c014e3c55))
* este paquete declara que aporta ([9367c44](https://github.com/getmilpa/mcp-server/commit/9367c44c8b77ed96c448abb741888e19c9d465f2))
* **manifest:** upgrade capability briefing, contracts, and metadata ([#35](https://github.com/getmilpa/mcp-server/issues/35)) ([441628c](https://github.com/getmilpa/mcp-server/commit/441628ce03775d282fd3b34c9dbb9ece65412e10))
* **mcp:** set isError=true on failed tools/call results ([#33](https://github.com/getmilpa/mcp-server/issues/33)) ([6d35837](https://github.com/getmilpa/mcp-server/commit/6d35837a61820c2dda13dac7d74fbffcddfca53f))
* receive milpa/core 0.6 — pin bump ([bb0add2](https://github.com/getmilpa/mcp-server/commit/bb0add205df1233df5117cdc26382100ee9db307))
* require milpa/core ^0.4 and milpa/tool-runtime ^0.4 ([93c74a7](https://github.com/getmilpa/mcp-server/commit/93c74a752f39409fef3bded8c532733f196e29da))
* require milpa/tool-runtime ^0.3 ([7cfdb54](https://github.com/getmilpa/mcp-server/commit/7cfdb547b9aca2b7a97511a9e46e9fae906533db))
* the capability contract speaks English ([49f28f5](https://github.com/getmilpa/mcp-server/commit/49f28f5f111cd76847153f52bab7edd7ec9b3e01))


### Miscellaneous Chores

* release 0.1.0 ([ac6af68](https://github.com/getmilpa/mcp-server/commit/ac6af6850415211352a909c7a94602c8f66323aa))

## [0.7.3](https://github.com/getmilpa/mcp-server/compare/v0.7.2...v0.7.3) (2026-12-19)

### Bug Fixes

* Run the release guard directly when Release Please creates a release and exclude the publishing run from the wait.
* Reject incomplete checks or active workflows when the release guard times out.

## [0.7.2](https://github.com/getmilpa/mcp-server/compare/v0.7.1...v0.7.2) (2026-12-16)


### Bug Fixes

* **manifest:** upgrade capability briefing, contracts, and metadata ([#35](https://github.com/getmilpa/mcp-server/issues/35)) ([441628c](https://github.com/getmilpa/mcp-server/commit/441628ce03775d282fd3b34c9dbb9ece65412e10))

## [0.7.1](https://github.com/getmilpa/mcp-server/compare/v0.7.0...v0.7.1) (2026-12-15)


### Bug Fixes

* **mcp:** set isError=true on failed tools/call results ([#33](https://github.com/getmilpa/mcp-server/issues/33)) ([6d35837](https://github.com/getmilpa/mcp-server/commit/6d35837a61820c2dda13dac7d74fbffcddfca53f))

## [0.7.0](https://github.com/getmilpa/mcp-server/compare/v0.6.0...v0.7.0) (2026-09-08)


### Features

* name the events holder in the manifest so a host reads them without constructing anything ([#23](https://github.com/getmilpa/mcp-server/issues/23)) ([9d5d963](https://github.com/getmilpa/mcp-server/commit/9d5d963c3d37ff93f96f61eb6dbd93a602f1fff0))

## [0.6.0](https://github.com/getmilpa/mcp-server/compare/v0.5.1...v0.6.0) (2026-09-08)


### Features

* declare every event this package dispatches to the dispatcher ([#21](https://github.com/getmilpa/mcp-server/issues/21)) ([8714c1d](https://github.com/getmilpa/mcp-server/commit/8714c1db3f4f7d116ea6c164da41d4b78816137c))

## [0.4.5](https://github.com/getmilpa/mcp-server/compare/v0.4.4...v0.4.5) (2026-08-04)


### Bug Fixes

* **capability:** declara el contrato de cada id que provee ([0c2a26f](https://github.com/getmilpa/mcp-server/commit/0c2a26fc2d62806d92c1f0038173671a9b357e66))

## [0.4.4](https://github.com/getmilpa/mcp-server/compare/v0.4.3...v0.4.4) (2026-08-04)


### Bug Fixes

* **composer:** declarar type milpa-capability para que el paquete sea descubrible por lo que es ([fd53740](https://github.com/getmilpa/mcp-server/commit/fd537403c59e821d75bc10be86559fb333402287))

## [0.4.3](https://github.com/getmilpa/mcp-server/compare/v0.4.2...v0.4.3) (2026-08-01)


### Bug Fixes

* the capability contract speaks English ([49f28f5](https://github.com/getmilpa/mcp-server/commit/49f28f5f111cd76847153f52bab7edd7ec9b3e01))

## [0.4.2](https://github.com/getmilpa/mcp-server/compare/v0.4.1...v0.4.2) (2026-08-01)


### Bug Fixes

* este paquete declara que aporta ([9367c44](https://github.com/getmilpa/mcp-server/commit/9367c44c8b77ed96c448abb741888e19c9d465f2))

## [0.4.1](https://github.com/getmilpa/mcp-server/compare/v0.4.0...v0.4.1) (2026-08-01)


### Bug Fixes

* **deps:** el pin de milpa/core acepta la linea 0.7 ([5cd325d](https://github.com/getmilpa/mcp-server/commit/5cd325d126f03473d89a63d6225c073c014e3c55))

## [0.4.0](https://github.com/getmilpa/mcp-server/compare/v0.3.3...v0.4.0) (2026-07-30)


### Features

* require milpa/tool-runtime ^0.9 ([f35908e](https://github.com/getmilpa/mcp-server/commit/f35908e73fe9e3043916aaf5f8fe003bf0383984))

## [0.3.3](https://github.com/getmilpa/mcp-server/compare/v0.3.2...v0.3.3) (2026-07-30)


### Bug Fixes

* catch up with the family's published versions ([42f5f95](https://github.com/getmilpa/mcp-server/commit/42f5f95149fb9f1983a3de38f57b1ee9f3d835c5))

## [0.3.2](https://github.com/getmilpa/mcp-server/compare/v0.3.1...v0.3.2) (2026-07-14)


### Bug Fixes

* accept milpa/tool-runtime ^0.5 || ^0.6 ([131eefb](https://github.com/getmilpa/mcp-server/commit/131eefb512d7aa6c3d5cfbccfc1f44aee567c223))

## [0.3.1](https://github.com/getmilpa/mcp-server/compare/v0.3.0...v0.3.1) (2026-07-12)


### Bug Fixes

* receive milpa/core 0.6 — pin bump ([bb0add2](https://github.com/getmilpa/mcp-server/commit/bb0add205df1233df5117cdc26382100ee9db307))

## [0.3.0](https://github.com/getmilpa/mcp-server/compare/v0.2.2...v0.3.0) (2026-07-08)


### ⚠ BREAKING CHANGES

* mcp.request (interceptable) / mcp.responded events

### Features

* mcp.request (interceptable) / mcp.responded events ([feaf192](https://github.com/getmilpa/mcp-server/commit/feaf192102f732eb68b4814b85549f073c0f1d44))

## [0.2.2](https://github.com/getmilpa/mcp-server/compare/v0.2.1...v0.2.2) (2026-07-08)


### Bug Fixes

* require milpa/core ^0.4 and milpa/tool-runtime ^0.4 ([93c74a7](https://github.com/getmilpa/mcp-server/commit/93c74a752f39409fef3bded8c532733f196e29da))

## [0.2.1](https://github.com/getmilpa/mcp-server/compare/v0.2.0...v0.2.1) (2026-07-08)


### Bug Fixes

* require milpa/tool-runtime ^0.3 ([7cfdb54](https://github.com/getmilpa/mcp-server/commit/7cfdb547b9aca2b7a97511a9e46e9fae906533db))

## [0.2.0](https://github.com/getmilpa/mcp-server/compare/v0.1.0...v0.2.0) (2026-07-08)


### ⚠ BREAKING CHANGES

* notification null-signal, never-throw envelopes, protocol 2025-06-18

### Features

* notification null-signal, never-throw envelopes, protocol 2025-06-18 ([15b2198](https://github.com/getmilpa/mcp-server/commit/15b2198349157925d3f36515107cc6d747cd8277))

## 0.1.0 (2026-07-07)


### Features

* milpa/mcp-server initial public release ([e6ef8d6](https://github.com/getmilpa/mcp-server/commit/e6ef8d6b7a05bf212ca612b231de7c72b36b9ec0))


### Miscellaneous Chores

* release 0.1.0 ([ac6af68](https://github.com/getmilpa/mcp-server/commit/ac6af6850415211352a909c7a94602c8f66323aa))
