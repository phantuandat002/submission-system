
<?php
require "../includes/auth_check.php";
if(isset($_FILES['file'])){
    move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/submissions/".$_FILES['file']['name']);
    echo "Uploaded";
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Nop bai</button>
</form>
