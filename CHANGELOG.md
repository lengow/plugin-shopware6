# Changelog

## [2.3.0](https://github.com/lengow/plugin-shopware6/compare/v2.2.5...v2.3.0) (2026-12-09)


### Features

* align reviewer assignment ([#53](https://github.com/lengow/plugin-shopware6/issues/53)) ([0fc0bb9](https://github.com/lengow/plugin-shopware6/commit/0fc0bb9484109f16a34c39c1e0f23644596bc19a))
* **orders:** keep marketplace VAT on B2B tax-free import ([#61](https://github.com/lengow/plugin-shopware6/issues/61)) ([97525a3](https://github.com/lengow/plugin-shopware6/commit/97525a3771b61e9b0f891306387a241c1fc3ff14))


### Bug Fixes

* **compatibility:** support Shopware 6.6.5 through 6.7.14 ([#58](https://github.com/lengow/plugin-shopware6/issues/58)) ([573264e](https://github.com/lengow/plugin-shopware6/commit/573264e0becb8af230df94be4e79cd19e8ec1c77))
* **performance:** load the lengow products of one product.loaded event in a single query ([#57](https://github.com/lengow/plugin-shopware6/issues/57)) ([6f0c9ef](https://github.com/lengow/plugin-shopware6/commit/6f0c9ef1ce3ca2d5e22e5f1fb48ac7a00f703786))

## [2.2.5](https://github.com/lengow/plugin-shopware6/compare/v2.2.4...v2.2.5) (2026-08-06)


### Bug Fixes

* **orders:** [PCMT-1832] preserve unmapped cart line prices ([#50](https://github.com/lengow/plugin-shopware6/issues/50)) ([3264365](https://github.com/lengow/plugin-shopware6/commit/32643658dbd350b13bd4b5d0962b5ab4b8d850fd))

## [2.2.4](https://github.com/lengow/plugin-shopware6/compare/v2.2.3...v2.2.4) (2026-07-30)


### Bug Fixes

* **import:** copy company from billing to shipping address when empty ([#47](https://github.com/lengow/plugin-shopware6/issues/47)) ([062c0e3](https://github.com/lengow/plugin-shopware6/commit/062c0e310ca7ff7ca454123d9125b16dbf0ad6e6))
* **orders:** [PCMT-1773] prevent null unit price crash during order i… ([#46](https://github.com/lengow/plugin-shopware6/issues/46)) ([84faf50](https://github.com/lengow/plugin-shopware6/commit/84faf5090f7348bb8a5929b69a0125dab303e0a4))

## [2.2.3](https://github.com/lengow/plugin-shopware6/compare/v2.2.2...v2.2.3) (2026-04-16)


### Bug Fixes

* **export:** fix images not exporting ([#43](https://github.com/lengow/plugin-shopware6/issues/43)) ([93debcb](https://github.com/lengow/plugin-shopware6/commit/93debcbf75d08c4d4a600e1b90c8c3d028805769))
* **export:** fix php warning headers already sent by using a StreamedResponse ([#42](https://github.com/lengow/plugin-shopware6/issues/42)) ([81c5f2e](https://github.com/lengow/plugin-shopware6/commit/81c5f2edecaa670456a122bea6ae8cef773b1af1))

## [2.2.2](https://github.com/lengow/plugin-shopware6/compare/v2.2.1...v2.2.2) (2026-04-15)


### Miscellaneous

* push version 2.2.2 ([#40](https://github.com/lengow/plugin-shopware6/issues/40)) ([f32721f](https://github.com/lengow/plugin-shopware6/commit/f32721f455c339ebd752ad97cb668ede941297df))

## [2.2.1](https://github.com/lengow/plugin-shopware6/compare/v2.2.0...v2.2.1) (2025-12-22)


### Bug Fixes

* **import:** fix wrong qty if max. order qty &lt; order qty ([#33](https://github.com/lengow/plugin-shopware6/issues/33)) ([2d1de45](https://github.com/lengow/plugin-shopware6/commit/2d1de4518d13dc297597176171eb60ad14536ea5))

## [2.2.0](https://github.com/lengow/plugin-shopware6/compare/v2.1.5...v2.2.0) (2025-10-07)


### Features

* **fast-orders:** add minutes param ([#30](https://github.com/lengow/plugin-shopware6/issues/30)) ([14ed836](https://github.com/lengow/plugin-shopware6/commit/14ed8367a953a0b111d5455d3324a242e2dc8f71))


### Bug Fixes

* **cicd:** Upgrade Release-please ([#31](https://github.com/lengow/plugin-shopware6/issues/31)) ([4005c7a](https://github.com/lengow/plugin-shopware6/commit/4005c7a1433fe202ed5f3e2896bea2159a463008))

## [2.1.5](https://github.com/lengow/plugin-shopware6/compare/v2.1.3...v2.1.5) (2025-09-03)


### chore

* release 2.1.5 ([#29](https://github.com/lengow/plugin-shopware6/issues/29)) ([39d33f6](https://github.com/lengow/plugin-shopware6/commit/39d33f66a09912f2c96f0edc1c474935bcb536a3))


### Bug Fixes

* **breadcrumb:** [PCMT-142] shopware6 catalog module connections csv error ([#26](https://github.com/lengow/plugin-shopware6/issues/26)) ([8f80c19](https://github.com/lengow/plugin-shopware6/commit/8f80c19b11b991da47b9feec135aa5e7a3880092))
* **catalog:** [PCMT-142] Catalog module connections issue 404 log ([#24](https://github.com/lengow/plugin-shopware6/issues/24)) ([82cc7e3](https://github.com/lengow/plugin-shopware6/commit/82cc7e383faf5d3fc1853e4d157b3aed431285e2))
* **import:** [PCMT-800] update customer addresses if they already exists ([#28](https://github.com/lengow/plugin-shopware6/issues/28)) ([336df08](https://github.com/lengow/plugin-shopware6/commit/336df083ea94c5fa7b3b115ee4f969451021980c))


### Miscellaneous

* **import:** [PCMT-279] add SQL lock mechanism to prevent duplicate process ([#25](https://github.com/lengow/plugin-shopware6/issues/25)) ([5cc7264](https://github.com/lengow/plugin-shopware6/commit/5cc72641a299e888f99ffbd9c6abadda4ece1f57))

## [2.1.3](https://github.com/lengow/plugin-shopware6/compare/v2.1.2...v2.1.3) (2025-03-24)


### Bug Fixes

* **export:** [PCMT-142] fix export for shopware6 ([#22](https://github.com/lengow/plugin-shopware6/issues/22)) ([478a8de](https://github.com/lengow/plugin-shopware6/commit/478a8debbe700250cdc2889e15c401dd3fe8f2b2))


### Miscellaneous

* **settings:** [PST-21910] change preprod to sandbox word ([#15](https://github.com/lengow/plugin-shopware6/issues/15)) ([85c82f2](https://github.com/lengow/plugin-shopware6/commit/85c82f2babc0b8a3a956d6e3a28ad2351789229c))

## [2.1.2](https://github.com/lengow/plugin-shopware6/compare/v2.1.1...v2.1.2) (2024-12-17)


### Bug Fixes

* **doc:** [PST-21935] change DOD ([#20](https://github.com/lengow/plugin-shopware6/issues/20)) ([a20b75f](https://github.com/lengow/plugin-shopware6/commit/a20b75ff9aaf0c3de1d2c6824a1cfbca5f645fd8))

## [2.1.1](https://github.com/lengow/plugin-shopware6/compare/v2.1.0...v2.1.1) (2024-10-15)


### Bug Fixes

* **connector:** [ECP-114] rate limit request for shopware ([#12](https://github.com/lengow/plugin-shopware6/issues/12)) ([1155320](https://github.com/lengow/plugin-shopware6/commit/1155320d4b2e5f2e84146f69f3092571a845cd16))
* **settings:** [PST-21875] auto create new config fields ([#13](https://github.com/lengow/plugin-shopware6/issues/13)) ([43330b1](https://github.com/lengow/plugin-shopware6/commit/43330b13f9c4ab63d386025ae95491d13da1b9b6))

## [2.1.0](https://github.com/lengow/plugin-shopware6/compare/v1.1.0...v2.1.0) (2024-10-01)


### Features

* **cicd:** Setup a basic CI ([#3](https://github.com/lengow/plugin-shopware6/issues/3)) ([5107359](https://github.com/lengow/plugin-shopware6/commit/51073593178a91554e4cbd0ae2752ab447f10a0a))
* **plugins:** [WIP][PST-21780] fix infinite loader in dashboard page of plugin ([#8](https://github.com/lengow/plugin-shopware6/issues/8)) ([ce350de](https://github.com/lengow/plugin-shopware6/commit/ce350de3dfd9692b651bb359e78d513e1d4c6c77))


### Bug Fixes

* bad request when 0 product in the product page selection ([#11](https://github.com/lengow/plugin-shopware6/issues/11)) ([ed208ad](https://github.com/lengow/plugin-shopware6/commit/ed208ada72db592e2999d911b97db1b3fe1a3941))
* **export:** add missing stock & release_date fields ([#6](https://github.com/lengow/plugin-shopware6/issues/6)) ([acffcfa](https://github.com/lengow/plugin-shopware6/commit/acffcfa22b1ce556e84cf5cebf4f3271d4c6777a))
* **import:** correctly add lengow payment method when importing order ([#7](https://github.com/lengow/plugin-shopware6/issues/7)) ([214e071](https://github.com/lengow/plugin-shopware6/commit/214e071ba46fc75421e9132183964a33dff82fd8))
* **lengow:** [ECP-110] Change lengow's logo for the new logo ([#5](https://github.com/lengow/plugin-shopware6/issues/5)) ([94a037a](https://github.com/lengow/plugin-shopware6/commit/94a037a128b3586f343fc0b065513ed6263681b9))


### Miscellaneous

* **ci-cd:** automatically update release-please version in files ([#9](https://github.com/lengow/plugin-shopware6/issues/9)) ([f8f0012](https://github.com/lengow/plugin-shopware6/commit/f8f0012343c8e786f9ce2f407a06fc41b606bc4c))
* **cicd:** Add a CI job to generate plugin checksums ([#10](https://github.com/lengow/plugin-shopware6/issues/10)) ([22b4fdb](https://github.com/lengow/plugin-shopware6/commit/22b4fdb9bc0a31efda676b1d43081c92662bd337))
* **clean:** Remove obsolete files ([5107359](https://github.com/lengow/plugin-shopware6/commit/51073593178a91554e4cbd0ae2752ab447f10a0a))
* Release 2.1.0 ([936da22](https://github.com/lengow/plugin-shopware6/commit/936da22e77b1acf0d1005edf99aeadc5dc640c32))

## v2.0.1
 - Feature: [Connector] API plan changed to API restrictions
 - Feature: [import] E-mail anonymize and encryption
 - Feature: [Import] Matching status for order import
 - Feature: [import] Support for fractional days in order import url in days parameter
 - BugFix: Hydrate address for FBA orders, when fields are null (amazon_us)

## v2.0.0
- Bugfix: [Symfony] Change annotation route to attribute route
- Bugfix: [VueJs] Fix template not display
- Bugfix: [VueJs] Fix Vuejs comptability for v2 and v3
- Bugfix: [VueJs] Fix grid for order and product page with replace sw-select-selection-list by sw-data-grid component
- Bugfix: [VueJs] Fix filter for date and image in template
- Bugfix: [VueJs] Fix lgw-lockable-string-field not reactive
- Bugfix: [Action] Fix no name for delivery state for getTechnicalName() in deliveryOrder when status order is changed for send action
- Bugfix: [Export] Fix wrong value for delivery delay by product
- Feature: Remove Tracker from plugin

## v1.2.1
- Bugfix: [install] Fix uninstall plugin when user want delete all data
- Bugfix: [install] Fix wrong definition of cron url and toolbox url
- Bugfix: [toolbox] Fix modified files feature
- Feature: Add return_tracking_number and return_carrier field if is optional argument and send this data in order action
- Feature: Add compatibility for Shopware 6.5.8

## v1.2.0
- Bugfix: [import] fix add product to Shopware Cart
- Bugfix: [action] Fix id Action is not integer

## v1.1.3
- Bugfix: [install] fix intallation plugin
- Bugfix: [global] Replace class EntityRepositoryInterface by EntityRepository
- Bugfix: [front] Use new class name for icon librairy of Shopware
- Bugfix: [import & export] Use new annotation for route scope
- Bugfix: [import] Fix use of RetryableQuery method
- Bugfix: [import] Not use id delivery address for DB Sharding
- Bugfix: [import] Add partial refunded state
- Bugfix: [import] Reimport order if VAT number is différent
- Feature: Add configurable URL environment to connect to Lengow in setting and add accessible setting in footer of module
- Feature: get details of modified file in toolbox

## v1.1.2
- Bugfix: [import] fix search carrier code

## v1.1.1
- Feature: Adding the PHP version in the toolbox
- Feature: Modification of the fallback urls of the Lengow Help Center
- Feature: Adding extra field update date in external toolbox

## v1.1.0
- Feature: Integration of order synchronization in the toolbox webservice
- Feature: Retrieving the status of an order in the toolbox webservice

## v1.0.2
- Feature: Outsourcing of the toolbox via webservice
- Feature: Added compatibility with Shopware 6.4
- Feature: Setting up a modal for the plugin update
- Bugfix: [export] remove html_entity_decode call when retrieving product description
- Bugfix: [export] fix headers fields duplication
- Bugfix: [export] fix image retrieval

## v1.0.1
- Bugfix: [export] Add parameters in product SQL requests
- Bugfix: [export] Use getFeedUrl() function in product grid

## v1.0.0
- Feature: Lengow Dashboard (contact, helper center and quick links)
- Feature: Product page with product selection by sales channel
- Feature: Direct retrieval of the Shopware catalog in Lengow
- Feature: Implementation of the Lengow order management screen
- Feature: Automatic synchronization of marketplace orders between Lengow and Shopware
- Feature: Management of orders sent by marketplaces
- Feature: Display of order types (express, B2B, delivered by marketplace)
- Feature: Quick fix import or send action error using refresh button
- Feature: Management of ship and cancel actions on orders
- Feature: Automatic verification of actions sent to the marketplace
- Feature: Automatic sending of action if the first shipment was a failure
- Feature: Sending a report email with order import and action upload errors
- Feature: Viewing all Lengow order Information on the Shopware order detail
- Feature: Help page with all necessary support links
- Feature: Toolbox with all Lengow information for support
- Feature: Download maintenance logs globally or per day
- Feature: Direct management of settings in the plugin interface
- Feature: Lengow account synchronisation directly from the plugin
