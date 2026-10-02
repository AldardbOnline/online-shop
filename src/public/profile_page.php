<div class="container">
    <h1>My Profile</h1>
    <p>Your account information.</p>
    <hr>

    <label><b>Name</b></label>
    <input type="text" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>

    <label><b>Email</b></label>
    <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>

    <hr>

    <a href="profile_edit.php" class="registerbtn" style="display:block; text-align:center; text-decoration:none;">
        Edit Profile
    </a>

    <div class="container signin" style="margin-top: 16px;">
        <p><a href="logout.php">Logout</a></p>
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
</style>
