<!-- <form action="" method="GET">
    <input type="hidden" name="flag" value="0">
    <input
        type="checkbox"
        name="flag"
        value="1"
        <?php if (isset($_GET['flag']) && $_GET['flag'] == '1') {
            echo 'checked';
        } ?>
        >
    <input
        type="checkbox"
        name="flag2"
        value="2"
        <?php if (isset($_GET['flag2']) && $_GET['flag2'] == '2') {
            echo 'checked';
        } ?>>
    <input
        type="checkbox"
        name="flag3"
        value="3"
        <?php if (isset($_GET['flag3']) && $_GET['flag3'] == '3') {
            echo 'checked';
        } ?>>
    <input type="submit">
</form> -->


<form action="" method="POST">
    <input type="hidden" name="flag" value="0">
    <input
        type="checkbox"
        name="flag"
        value="1"
        <?php if (isset($_POST['flag']) && $_POST['flag'] == '1') {
            echo 'checked';
        } ?>
        >
    <input type="text" name="test" value="<?= $_POST['test'] ?? null?>">
    <input type="submit">
</form>