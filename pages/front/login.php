<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Hesab</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <?php if ($loginError): ?>
                    <div class="alert alert-danger"><?= $loginError ?></div>
                <?php endif; ?>

                <?php if ($registerError): ?>
                    <div class="alert alert-danger"><?= $registerError ?></div>
                <?php endif; ?>

                <ul class="nav nav-tabs mb-3">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#loginTab">Login</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#regTab">Qeydiyyat</button>
                    </li>
                </ul>

                <div class="tab-content">

                    <div class="tab-pane fade show active" id="loginTab">
                        <form method="post">
                            <label>Email</label>
                            <input type="email" name="l_email" class="form-control mb-2" required>
                            <label>Şifrə</label>
                            <input type="password" name="l_password" class="form-control mb-2" required>
                            <div class="text-end">
                                <button name="login" class="btn btn-primary">Daxil ol</button>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="regTab">
                        <form method="post">
                            <label>Ad</label>
                            <input type="text" name="r_name" class="form-control mb-2" required>
                            <label>Email</label>
                            <input type="email" name="r_email" class="form-control mb-2" required>
                            <label>Şifrə</label>
                            <input type="password" name="r_password" class="form-control mb-2" required>
                            <div class="text-end">
                                <button name="register" class="btn btn-success">Qeydiyyat</button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>