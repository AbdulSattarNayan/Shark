<?php
require_once __DIR__ . '/../init.php';
session_destroy();
json_response(['success'=>true]);
