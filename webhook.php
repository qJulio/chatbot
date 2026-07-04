<?php
$hub_verify_token = 'bot_marketplace_hnd';
if ($_REQUEST['hub_verify_token'] === $hub_verify_token) {
    echo $_REQUEST['hub_challenge'];
}
?>
