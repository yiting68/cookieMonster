<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Complete</title>

</head>

<style>
    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap");

    body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.5);
        font-family: "Inter", sans-serif;
        color: #1d211c;
        overflow: hidden; /* Prevents scrolling */
    }

    .checkout {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 32px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        text-align: center;
        opacity: 0;
        animation: popUp 0.3s ease forwards;
    }

    .icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(to top, #f2f2f280, #e0e0e080);
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 1rem;
        opacity: 0;
        animation: fadeIn 0.5s ease forwards;
        animation-delay: 0.3s;
    }

    .icon::before {
        content: "\2713"; /* Checkmark */
        font-size: 32px;
        color: #46a758;
        background-color: #ffffff;
        border-radius: 50%;
        padding: 5px;
    }

    h1 {
        margin: 0.5rem 0;
        font-size: 24px;
        opacity: 0;
        animation: fadeIn 0.5s ease forwards;
        animation-delay: 0.6s;
    }

    p {
        margin: 0;
        font-size: 14px;
        color: #60655f;
        opacity: 0;
        animation: fadeIn 0.5s ease forwards;
        animation-delay: 0.9s;
    }

    button {
        margin-top: 1rem;
        padding: 0.5rem 1.5rem;
        background-color: #46a758;
        color: #ffffff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        opacity: 0;
        animation: fadeIn 0.5s ease forwards;
        animation-delay: 1.2s;
    }

    button:hover {
        background-color: #3b8c4d;
    }

    @keyframes popUp {
        0% {
            transform: scale(0.9);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<body>
    <div class="checkout">
        <div class="icon"></div>
        <h1>Your order is complete!</h1>
        <p>We will deliver it as soon as possible.</p>
        <button onclick="window.location.href='homepage.php'">Back to homepage</button>
    </div>
</body>

</html>