<?php 

    function MovieFile($name){
        $image = date('y-m-d-h-i-s').'_'.$_FILES[$name]['name'];
        $tmp_name = $_FILES[$name]['tmp_name'];
        $pathImage = '../public/images/'.$image;
        move_uploaded_file($tmp_name,$pathImage);

        return $image;
    }

?>