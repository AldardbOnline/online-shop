<div class="container">
    <h1>Edit Profile</h1>
    <p>Update your account information.</p>
    <hr>

    <form action="profile_edit.php" method="POST">
        <label for="name"><b>Name</b></label>
        <?php if (isset($errors['name'])): ?>
            <label class="error"><?php echo $errors['name']; ?></label>
        <?php endif; ?>
        <input type="text" placeholder="Enter Name" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

        <label for="email"><b>Email</b></label>
        <?php if (isset($errors['email'])): ?>
            <label class="error"><?php echo $errors['email']; ?></label>
        <?php endif; ?>
        <input type="text" placeholder="Enter Email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label for="new_psw"><b>New Password</b></label>
        <small>Оставьте пустым, если не хотите менять пароль</small>
        <?php if (isset($errors['new_psw'])): ?>
            <label class="error"><?php echo $errors['new_psw']; ?></label>
        <?php endif; ?>
        <input type="password" placeholder="Enter New Password" name="new_psw" id="new_psw">

        <label for="new_psw-repeat"><b>Repeat New Password</b></label>
        <?php if (isset($errors['new_psw-repeat'])): ?>
            <label class="error"><?php echo $errors['new_psw-repeat']; ?></label>
        <?php endif; ?>
        <input type="password" placeholder="Repeat New Password" name="new_psw-repeat" id="new_psw-repeat">
        <hr>

        <button type="submit" class="registerbtn">Save Changes</button>
    </form>

    <div class="container signin" style="margin-top: 16px;">
        <p><a href="profile.php">Back to Profile</a></p>
    </div>
</div>

<style>
    * {box-sizing: border-box}

    .container {
        padding: 16px;
    }

    input[type=text], input[type=password] {
        width: 100%;
        padding: 15px;
        margin: 5px 0 22px 0;
        display: inline-block;
        border: none;
        background: #f1f1f1;
    }

    input[type=text]:focus, input[type=password]:focus {
        background-color: #ddd;
        outline: none;
    }

    hr {
        border: 1px solid #f1f1f1;
        margin-bottom: 25px;
    }

    .registerbtn {
        background-color: #04AA6D;
        color: white;
        padding: 16px 20px;
        margin: 8px 0;
        border: none;
        cursor: pointer;
        width: 100%;
        opacity: 0.9;
    }

    .registerbtn:hover {
        opacity: 1;
    }

    a {
        color: dodgerblue;
    }

    .signin {
        background-color: #f1f1f1;
        text-align: center;
    }

    .error {
        color: red;
        display: block;
        margin-bottom: 5px;
        font-size: 14px;
    }

    small {
        display: block;
        color: #666;
        margin-bottom: 5px;
    }
</style>