<?php
/**
 * Supported cities. Flag identifiers refer to bundled square SVGs.
 *
 * @package GT_Global_Time
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Europe.
	'AMSTERDAM'        => array( 'timezone' => 'Europe/Amsterdam', 'flag' => 'nl' ),
	'ATHENS'           => array( 'timezone' => 'Europe/Athens', 'flag' => 'gr' ),
	'BERLIN'           => array( 'timezone' => 'Europe/Berlin', 'flag' => 'de' ),
	'BRATISLAVA'       => array( 'timezone' => 'Europe/Bratislava', 'flag' => 'sk' ),
	'BRUSSELS'         => array( 'timezone' => 'Europe/Brussels', 'flag' => 'be' ),
	'BUDAPEST'         => array( 'timezone' => 'Europe/Budapest', 'flag' => 'hu' ),
	'BUCHAREST'        => array( 'timezone' => 'Europe/Bucharest', 'flag' => 'ro' ),
	'COPENHAGEN'       => array( 'timezone' => 'Europe/Copenhagen', 'flag' => 'dk' ),
	'DUBLIN'           => array( 'timezone' => 'Europe/Dublin', 'flag' => 'ie' ),
	'HELSINKI'         => array( 'timezone' => 'Europe/Helsinki', 'flag' => 'fi' ),
	'LISBON'           => array( 'timezone' => 'Europe/Lisbon', 'flag' => 'pt' ),
	'LJUBLJANA'        => array( 'timezone' => 'Europe/Ljubljana', 'flag' => 'si' ),
	'LONDON'           => array( 'timezone' => 'Europe/London', 'flag' => 'gb' ),
	'LUXEMBOURG'       => array( 'timezone' => 'Europe/Luxembourg', 'flag' => 'lu' ),
	'MADRID'           => array( 'timezone' => 'Europe/Madrid', 'flag' => 'es' ),
	'NICOSIA'          => array( 'timezone' => 'Asia/Nicosia', 'flag' => 'cy' ),
	'OSLO'             => array( 'timezone' => 'Europe/Oslo', 'flag' => 'no' ),
	'PARIS'            => array( 'timezone' => 'Europe/Paris', 'flag' => 'fr' ),
	'PRAGUE'           => array( 'timezone' => 'Europe/Prague', 'flag' => 'cz' ),
	'REYKJAVIK'        => array( 'timezone' => 'Atlantic/Reykjavik', 'flag' => 'is' ),
	'ROME'             => array( 'timezone' => 'Europe/Rome', 'flag' => 'it' ),
	'SOFIA'            => array( 'timezone' => 'Europe/Sofia', 'flag' => 'bg' ),
	'STOCKHOLM'        => array( 'timezone' => 'Europe/Stockholm', 'flag' => 'se' ),
	'TALLINN'          => array( 'timezone' => 'Europe/Tallinn', 'flag' => 'ee' ),
	'VIENNA'           => array( 'timezone' => 'Europe/Vienna', 'flag' => 'at' ),
	'VILNIUS'          => array( 'timezone' => 'Europe/Vilnius', 'flag' => 'lt' ),
	'WARSAW'           => array( 'timezone' => 'Europe/Warsaw', 'flag' => 'pl' ),
	'ZAGREB'           => array( 'timezone' => 'Europe/Zagreb', 'flag' => 'hr' ),
	'ZURICH'           => array( 'timezone' => 'Europe/Zurich', 'flag' => 'ch' ),

	// Latin America.
	'BUENOS AIRES'     => array( 'timezone' => 'America/Argentina/Buenos_Aires', 'flag' => 'ar' ),
	'SÃO PAULO'        => array( 'timezone' => 'America/Sao_Paulo', 'flag' => 'br' ),
	'SANTIAGO'         => array( 'timezone' => 'America/Santiago', 'flag' => 'cl' ),
	'BOGOTÁ'           => array( 'timezone' => 'America/Bogota', 'flag' => 'co' ),
	'MEXICO CITY'      => array( 'timezone' => 'America/Mexico_City', 'flag' => 'mx' ),

	// Canada.
	'TORONTO'          => array( 'timezone' => 'America/Toronto', 'flag' => 'ca' ),
	'VANCOUVER'        => array( 'timezone' => 'America/Vancouver', 'flag' => 'ca' ),
	'MONTREAL'         => array( 'timezone' => 'America/Toronto', 'flag' => 'ca' ),
	'CALGARY'          => array( 'timezone' => 'America/Edmonton', 'flag' => 'ca' ),
	'EDMONTON'         => array( 'timezone' => 'America/Edmonton', 'flag' => 'ca' ),

	// United States.
	'NEW YORK'         => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'LOS ANGELES'      => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'CHICAGO'          => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'HOUSTON'          => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'PHILADELPHIA'     => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'PHOENIX'          => array( 'timezone' => 'America/Phoenix', 'flag' => 'us' ),
	'SAN ANTONIO'      => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'SAN DIEGO'        => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'DALLAS'           => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'SAN JOSE'         => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'AUSTIN'           => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'JACKSONVILLE'     => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'INDIANAPOLIS'     => array( 'timezone' => 'America/Indiana/Indianapolis', 'flag' => 'us' ),
	'SAN FRANCISCO'    => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'COLUMBUS'         => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'FORT WORTH'       => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'CHARLOTTE'        => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'DETROIT'          => array( 'timezone' => 'America/Detroit', 'flag' => 'us' ),
	'EL PASO'          => array( 'timezone' => 'America/Denver', 'flag' => 'us' ),
	'SEATTLE'          => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'DENVER'           => array( 'timezone' => 'America/Denver', 'flag' => 'us' ),
	'WASHINGTON'       => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'BOSTON'           => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'MEMPHIS'          => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'NASHVILLE'        => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'PORTLAND'         => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'OKLAHOMA CITY'    => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'LAS VEGAS'        => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'LOUISVILLE'       => array( 'timezone' => 'America/Kentucky/Louisville', 'flag' => 'us' ),
	'BALTIMORE'        => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'MILWAUKEE'        => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'ALBUQUERQUE'      => array( 'timezone' => 'America/Denver', 'flag' => 'us' ),
	'TUCSON'           => array( 'timezone' => 'America/Phoenix', 'flag' => 'us' ),
	'FRESNO'           => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'SACRAMENTO'       => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'KANSAS CITY'      => array( 'timezone' => 'America/Chicago', 'flag' => 'us' ),
	'ATLANTA'          => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),
	'LONG BEACH'       => array( 'timezone' => 'America/Los_Angeles', 'flag' => 'us' ),
	'COLORADO SPRINGS' => array( 'timezone' => 'America/Denver', 'flag' => 'us' ),
	'MIAMI'            => array( 'timezone' => 'America/New_York', 'flag' => 'us' ),

	// Asia and Australia.
	'TOKYO'            => array( 'timezone' => 'Asia/Tokyo', 'flag' => 'jp' ),
	'SYDNEY'           => array( 'timezone' => 'Australia/Sydney', 'flag' => 'au' ),
);
