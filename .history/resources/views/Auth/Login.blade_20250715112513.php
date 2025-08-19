<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="icon" href="dist/img/AdminLTELogo.png">
    <title>SHADOWBITES | LOGIN</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap");
        * {
            margin: 0px;
            padding: 0px;
            box-sizing: border-box;
        }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url("image/Stay1.png");
            background-size: cover;
            background-position: center;
            min-height: 500px;
            font-family: "Montserrat", sans-serif;
            background-repeat: no-repeat;
            height: 100vh;
        }
        .box {
            position: relative;
            width: 100%;
            height: 40px;
            background-color: #edf3f9;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .box::after {
            content: "";
            position: absolute;
            width: 500px;
            height: 300px;
            transition: all 0.3s ease;
        }
        .box::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 300px;
            transition: all 0.3s ease;
        }
        .box-animation::before {
            animation: animateInputBorder 4s linear infinite;
            animation-delay: -2s;
            background-image: conic-gradient(
                transparent,
                transparent,
                transparent,
                #46713d
            );
        }
        .box-animation::after {
            animation: animateInputBorder 4s linear infinite;
            background-image: conic-gradient(
                transparent,
                transparent,
                transparent,
                #1a3719
            );
        }
        @keyframes animateInputBorder {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        .box span {
            position: absolute;
            inset: 3px;
            background-color: #edf3f9;
            border-radius: 10px;
            z-index: 2;
        }
        .box span input {
            width: 100%;
            height: 100%;
            border: none;
            background-color: transparent;
            color: black;
            font-size: 20px;
            padding: 16px;
            position: relative;
        }
        .box span input:focus {
            outline: none;
            box-shadow: none;
        }
        .form-container {
            padding: 70px 0px;
            background-color: #d0deec;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            width: 50%;
            transition: 0.3s;
            min-height: 540px;
            z-index: 1;
            display: inline-flex;
            align-items: center;
        }
        .left-right .login-form {
            transform: translateX(-100%);
        }
        .form-wraper .input-group:not(:last-child) {
            margin-bottom: 5px;
        }
        .signUp-form {
            transform: translateX(100%);
        }
        .left-right .signUp-form {
            transform: translateX(0%);
        }
        .form-wraper {
            padding: 0px 40px;
            position: absolute;
            width: 100%;
            transition: 0.3s;
        }
        .action-button button {
            border-radius: 10px;
            font-family: "Avenir Next";
            font-size: 20px;
            padding: 0.5rem 3rem;
            color: black;
            box-shadow: 0 0 6px 0 rgba(157, 96, 212, 0.5);
            border: solid 3px transparent;
            background-image: linear-gradient(
                rgba(255, 255, 255, 0),
                rgba(255, 255, 255, 0)
            ),
            linear-gradient(101deg, #46713d, #1a3719);
            background-origin: border-box;
            background-clip: content-box, border-box;
            box-shadow: none;
            color: #edf3f9;
            width: 100%;
            padding: 10px;
            margin-top: 30px;
            transition: all 0.3s ease;
        }
        .action-button button:hover {
            color: rgb(20, 20, 20);
            box-shadow: 2px 1000px 1px #edf3f9 inset;
        }
        .form-title {
            margin-bottom: 30px;
        }
        .main-form-container {
            min-width: 800px;
            background-color: rgba(255, 255, 255, 0.152);
            border-radius: 10px;
            position: relative;
            height: 400px;
            display: flex;
            align-items: center;
        }
        .bg-btn-container {
            display: flex;
            align-items: center;
            justify-content: space-around;
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
        }
        .left-right {
            transform: translateX(100%);
        }
        .section {
            min-height: 800px;
        }
    </style>
</head>
<body>
    <section>
        <div class="main-form-container">
            <div id="form_sectionX" class="form-container">
                <div class="login-form form-wraper">
                    <div>
                        <form action="/login" method="POST">
                            @csrf
                            <div class="form-title">
                                <h2>Login</h2>
                            </div>
                            <div class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="Username" id="username" name="username" class="myInput" type="text" required />
                                    </span>
                                </div>
                            </div>
                            <div class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="Password" id="password" name="password" class="myInput" type="password" required />
                                    </span>
                                </div>
                            </div>
                            <div class="action-button">
                                <button type="submit">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- <div class="signUp-form form-wraper">
                    <form action="/register" method="POST">
                        @csrf
                        <div>
                            <div class="form-title">
                                <h2>Register</h2>
                            </div>
                            <div class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="Username" name="username" class="myInput" type="text" required />
                                    </span>
                                </div>
                            </div>
                            <div class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="Full Name" name="full_name" class="myInput" type="text" required />
                                    </span>
                                </div>
                            </div>
                            <div style="margin-bottom: px;" class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="Password" name="password" class="myInput" type="password" required />
                                    </span>
                                </div>
                            </div>
                            <div class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="Email" name="email" class="myInput" type="email" required />
                                    </span>
                                </div>
                            </div>
                            <div class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="No Handphone" name="phone_number" class="myInput" type="number" required />
                                    </span>
                                </div>
                            </div>
                            <div class="input-group">
                                <div class="box">
                                    <span>
                                        <input placeholder="Address" name="address" class="myInput" type="text" required />
                                    </span>
                                </div>
                            </div>
                            <div class="action-button">
                                <button type="submit">Register</button>
                            </div>
                        </div>
                    </form>
                </div> --}}
            </div>
            {{-- <div id="multiple-btn" class="bg-btn-container">
                <div class="action-button">
                    <button type="submit">Login</button>
                </div>
                <div class="action-button">
                    <button>Register</button>
                </div>
            </div> --}}
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if (Session::has('message'))
                Swal.fire({
                    text: '{{ Session::get('message') }}',
                    icon: '{{ Session::get('message_type') }}', // Sesuaikan dengan 'success', 'error', dll.
                    showConfirmButton: true,
                    timer: 2500
                });
            @endif
        });

        const inputs = document.querySelectorAll("input");
        inputs.forEach(function (input) {
            input.addEventListener("focus", function () {
                const parentElement = input.parentElement.parentElement;
                parentElement.classList.add("box-animation");
            });
            input.addEventListener("blur", function () {
                const parentElement = input.parentElement.parentElement;
                parentElement.classList.remove("box-animation");
            });
        });

        const buttons = document.querySelectorAll("#multiple-btn button");
        const form_container = document.getElementById('form_section');
        buttons.forEach((button) => {
            button.addEventListener("click", () => {
                form_container.classList.toggle("left-right");
            });
        });
    </script>
</body>
</html>
