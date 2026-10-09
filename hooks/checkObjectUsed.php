<?php
//
// Description
// -----------
// This function will check for objects that are referenced in other modules.
//
// Arguments
// ---------
// ciniki:
// tnid:
// args: The arguments for the hook
//
// Returns
// -------
//
function ciniki_reslib_hooks_checkObjectUsed(&$ciniki, $tnid, $args) {

    ciniki_core_loadMethod($ciniki, 'ciniki', 'core', 'private', 'dbCount');

    // Set the default not used
    $used = 'no';
    $count = 0;
    $msg = '';

    //
    // Check for images
    //
    if( $args['object'] == 'ciniki.images.image' ) {
        //
        // Check the tables
        //
        $strsql = "SELECT 'items', COUNT(*) "
            . "FROM ciniki_reslib_categories "
            . "WHERE image_id = '" . ciniki_core_dbQuote($ciniki, $args['object_id']) . "' "
            . "AND tnid = '" . ciniki_core_dbQuote($ciniki, $tnid) . "' "
            . "";
        $rc = ciniki_core_dbCount($ciniki, $strsql, 'ciniki.reslib', 'num');
        if( $rc['stat'] != 'ok' ) {
            return $rc;
        }
        if( isset($rc['num']['items']) && $rc['num']['items'] > 0 ) {
            $used = 'yes';
            $count = $rc['num']['items'];
            $msg .= "The image is still used by " . $rc['num']['items'] . " categor" . ($rc['num']['items'] > 1 ? 'ies' : 'y') . " in the Resource Library";
        }
        
        //
        // Check the items
        //
        $strsql = "SELECT 'items', COUNT(*) "
            . "FROM ciniki_reslib_items "
            . "WHERE thumbnail_image_id = '" . ciniki_core_dbQuote($ciniki, $args['object_id']) . "' "
            . "AND tnid = '" . ciniki_core_dbQuote($ciniki, $tnid) . "' "
            . "";
        $rc = ciniki_core_dbCount($ciniki, $strsql, 'ciniki.reslib', 'num');
        if( $rc['stat'] != 'ok' ) {
            return $rc;
        }
        if( isset($rc['num']['items']) && $rc['num']['items'] > 0 ) {
            $used = 'yes';
            $count = $rc['num']['items'];
            $msg .= "The image is still used by " . $rc['num']['items'] . " item thumbnail" . ($rc['num']['items'] > 1 ? 's' : '') . " in Resource Library";
        }
        
        //
        // Check the sections
        //
        $strsql = "SELECT 'items', COUNT(*) "
            . "FROM ciniki_reslib_sections "
            . "WHERE image_id = '" . ciniki_core_dbQuote($ciniki, $args['object_id']) . "' "
            . "AND tnid = '" . ciniki_core_dbQuote($ciniki, $tnid) . "' "
            . "";
        $rc = ciniki_core_dbCount($ciniki, $strsql, 'ciniki.reslib', 'num');
        if( $rc['stat'] != 'ok' ) {
            return $rc;
        }
        if( isset($rc['num']['items']) && $rc['num']['items'] > 0 ) {
            $used = 'yes';
            $count = $rc['num']['items'];
            $msg .= "The image is still used by " . $rc['num']['items'] . " section" . ($rc['num']['items'] > 1 ? 's' : '') . " in the Resource Library";
        }
        
        //
        // Check the tables
        //
        $strsql = "SELECT 'items', COUNT(*) "
            . "FROM ciniki_reslib_subcategories "
            . "WHERE image_id = '" . ciniki_core_dbQuote($ciniki, $args['object_id']) . "' "
            . "AND tnid = '" . ciniki_core_dbQuote($ciniki, $tnid) . "' "
            . "";
        $rc = ciniki_core_dbCount($ciniki, $strsql, 'ciniki.reslib', 'num');
        if( $rc['stat'] != 'ok' ) {
            return $rc;
        }
        if( isset($rc['num']['items']) && $rc['num']['items'] > 0 ) {
            $used = 'yes';
            $count = $rc['num']['items'];
            $msg .= "The image is still used by " . $rc['num']['items'] . " subcategor" . ($rc['num']['items'] > 1 ? 'ies' : '') . " in the Resource Library";
        }
    }

    return array('stat'=>'ok', 'used'=>$used, 'count'=>$count, 'msg'=>$msg);
}
?>
