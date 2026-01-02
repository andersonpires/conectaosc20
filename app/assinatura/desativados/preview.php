<?php
session_start();
$preview = $_SESSION['preview_temp'];
$pdfFile = $_SESSION['pdf_temp'];
?>

<!DOCTYPE html>
<html>
<head>
<style>
#preview-area {
    position: relative;
    display: inline-block;
}
#assinatura {
    width: 150px;
    height: 50px;
    background: rgba(0,0,0,0.2);
    backdrop-filter: blur(2px);
    border: 2px dashed #333;
    position: absolute;
    left: 50px;
    top: 50px;
    cursor: move;
}
</style>

<script>
let drag = false;
let offsetX, offsetY;

document.addEventListener("DOMContentLoaded", () => {
    const box = document.getElementById("assinatura");
    box.addEventListener("mousedown", (e)=>{
        drag = true;
        offsetX = e.offsetX;
        offsetY = e.offsetY;
    });

    document.addEventListener("mouseup", ()=> drag = false);

    document.addEventListener("mousemove", (e)=>{
        if(drag){
            const preview = document.getElementById("preview-area");
            const rect = preview.getBoundingClientRect();

            let x = e.clientX - rect.left - offsetX;
            let y = e.clientY - rect.top - offsetY;

            box.style.left = x + "px";
            box.style.top  = y + "px";

            document.getElementById("xpos").value = x;
            document.getElementById("ypos").value = y;
        }
    });
});
</script>

</head>

<body>

<h2>Posicione a assinatura na página</h2>

<div id="preview-area">
    <img src="<?= $_SESSION['BASE_URL'].'/app/assinatura/originais/'.basename($preview) ?>" style="width:800px">
    <div id="assinatura">Assinatura</div>
</div>

<form method="POST" action="finaliza.php">
    <input type="hidden" id="xpos" name="xpos" value="50">
    <input type="hidden" id="ypos" name="ypos" value="50">
    <button class="btn btn-success mt-3">Assinar Documento</button>
</form>

</body>
</html>
