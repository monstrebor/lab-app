<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "LAB-APP | Student & Employee Management System" ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/lab-app/public/assets/bootstrap/css/bootstrap.min.css">

    <!--  Custom CSS -->
    <link rel="stylesheet" href="/lab-app/public/assets/css/partials.css">
    <link rel="stylesheet" href="/lab-app/public/assets/css/styles.css">
    <link rel="stylesheet" href="/lab-app/public/assets/css/login.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <!-- FontAwesome  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <main>
        <?= $content ?? '' ?>
    </main>

    <!-- JavaScript -->
    <script src="/hrmsys/public/assets/js/navbar.js"></script>
    <script src="/hrmsys/public/assets/js/scripts.js"></script>
    <script src="/hrmsys/public/assets/js/sidebar.js"></script>
    <script src="/hrmsys/public/assets/js/currentTime.js"></script>
    <script src="/hrmsys/public/assets/js/editUserModal.js"></script>
    <script src="/hrmsys/public/assets/js/changePasswordModal.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>