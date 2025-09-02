<form action="process.php" method="post" target="_self" enctype="application/x-www-form-urlencoded">
    <h1>Filter using APT</h1>
    <div>
        <label for="">From</label>
        <input type="text" name="origin" id="">
    </div>
    <div>
        <label for="">To</label>
        <input type="text" name="destination" id="">
    </div>
    <div>
        <label for="">To</label>
        <input type="date" name="date" id="">
    </div>
    <button type="submit" name="action" value="filter">Apply</button>
</form>