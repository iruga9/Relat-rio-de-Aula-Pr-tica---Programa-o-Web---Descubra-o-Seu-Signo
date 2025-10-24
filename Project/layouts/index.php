<?php include('header.php'); ?>

<div class="container">
    <form id="signo-form" method="POST" action="show_zodiac_sign.php" class="form-container">
        <div class="mb-3">
            <label for="data_nascimento" class="form-label">Digite sua data de nascimento:</label>
            <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
        </div>
        <button type="submit" class="btn btn-primary">Descobrir signo</button>
    </form>
</div>

<?php include('footer.php'); ?>
