<?php
require 'ClassAutoLoad.php';
$ObjLayout->header($conf);
$ObjLayout->navbar($conf);
$ObjLayout->simple_banner($conf);
$ObjLayout->form_frame($conf, $ObjForm, $ObjFncs);
$ObjLayout->footer($conf);