<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$ss = \Bxx\Stringstorage::getInstance();
$phone = \Bitrix\Main\PhoneNumber\Parser::getInstance()->parse($ss->getStringVal('phone'));
?>
</main>
<footer class="footer">
    
</footer>
<?include(\Bitrix\Main\Application::getDocumentRoot().'/local/templates/.default/footer.php');?>