<p>Ждем ваш отзыв.</p>
<form action="" method="GET">
    <textarea name="post" placeholder="место для отзыва"></textarea>
    <input type="submit" value="btn" name="btn">
</form>

<?=  
!empty($_GET['post']) ?  "<p> {$_GET['post']}</p>" : null;
    
?>