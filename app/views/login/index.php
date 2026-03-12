<div class="container-fluid">
    <h1>login petugas</h1>

    <form action="<?= BASE_URL ?>/login/sign" method="post">

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control">
        </div>
        <div class="form-group">
            <label for="password">password</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">kirim</button>
    </form>
</div>