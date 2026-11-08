<?php
//
// Description
// -----------
// This script will update the titlelists fulltitle fields.
//

//
// Initialize Ciniki by including the ciniki_api.php
//
global $ciniki_root;
$ciniki_root = dirname(__FILE__);
if( !file_exists($ciniki_root . '/ciniki-api.ini') ) {
    $ciniki_root = dirname(dirname(dirname(dirname(__FILE__))));
}
// loadMethod is required by all function to ensure the functions are dynamically loaded
require_once($ciniki_root . '/ciniki-mods/core/private/loadMethod.php');
require_once($ciniki_root . '/ciniki-mods/core/private/init.php');

$rc = ciniki_core_init($ciniki_root, 'rest');
if( $rc['stat'] != 'ok' ) {
    error_log("unable to initialize core");
    exit(1);
}

//
// Setup the $ciniki variable to hold all things ciniki.  
//
$ciniki = $rc['ciniki'];

ciniki_core_loadMethod($ciniki, 'ciniki', 'core', 'private', 'dbQuote');
ciniki_core_loadMethod($ciniki, 'ciniki', 'core', 'private', 'dbUpdate');
ciniki_core_loadMethod($ciniki, 'ciniki', 'core', 'private', 'dbHashQuery');
ciniki_core_loadMethod($ciniki, 'ciniki', 'images', 'private', 'loadCacheThumbnail');
ciniki_core_loadMethod($ciniki, 'ciniki', 'images', 'private', 'loadCacheOriginal');
ciniki_core_loadMethod($ciniki, 'ciniki', 'reslib', 'private', 'itemKeywordsUpdate');

//
// Get the titles
//
$strsql = "SELECT id, tnid "
    . "FROM ciniki_reslib_items AS items "
    . "";
$rc = ciniki_core_dbHashQuery($ciniki, $strsql, 'ciniki.musicfestivals', 'title');
if( $rc['stat'] != 'ok' ) {
    print_r($rc);
    exit;
}
$items = isset($rc['rows']) ? $rc['rows'] : array();

foreach($items as $item) {
    $update_args = [];

    $rc = ciniki_reslib_itemKeywordsUpdate($ciniki, $item['tnid'], $item['id']);
    if( $rc['stat'] != 'ok' ) {
        print_r($rc);
        exit;
    }
}

print "Done\n";

?>
