<?php

namespace MediaWiki\Extension\StopForumSpam;

use MediaWiki\Logger\LoggerFactory;
use MediaWiki\MediaWikiServices;

/** @phpcs-require-sorted-array */
return [
	'StopForumSpam.DenyListManager' => static function ( MediaWikiServices $services ): DenyListManager {
		return new DenyListManager(
			$services->getHttpRequestFactory(),
			$services->getLocalServerObjectCache(),
			$services->getMainWANObjectCache(),
			LoggerFactory::getInstance( 'DenyList' )
		);
	},
];
