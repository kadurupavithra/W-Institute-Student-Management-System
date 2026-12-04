
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <title>Contact Us - W-Institute</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: white;
        }

        nav {
            background-color: skyblue;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
        }

        .heading {
            text-align: center;
            margin: 40px;
        }

        .heading h1 {
            font-size: 35px;
            color: #333;
        }

        .contact_container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            padding: 20px;
        }

        .contact_box {
            background-color: skyblue;
            width: 250px;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
        }

        .contact_box h2 {
            margin-bottom: 15px;
            color: #222;
        }

        .contact_box p {
            color: #333;
            line-height: 25px;
        }

        .footer {
            background-color: black;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 70px;
            font-size: 18px;
        }

    </style>

</head>

<body>

    <nav>

        <label class="logo">
            W-Institute
        </label>

        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="admission.php">Admission</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>

    </nav>

    <div class="heading">

        <h1>Contact Us</h1>

        <p>We are happy to help you. Get in touch with us!</p>

    </div>

    <div class="contact_container">

        <div class="contact_box">

            <h2>Address</h2>

            <p>
                W-Institute<br>
                5th Floor, CPR Tower, above Vysya Bank, Vysya Bank Colony, Stage 2, BTM Layout, Bengaluru, Karnataka 560076
            </p>
            </p>

        </div>

        <div class="contact_box">

            <h2>Phone</h2>

            <p>
                Contact Number<br>
                6304421317
            </p>

        </div>

        <div class="contact_box">

            <h2>Email</h2>
             
            <p>
                Email Address<br>
                developer@gmail.com
                

        </div>

        <div class="contact_box">

            <h2>Working Hours</h2>

            <p>
                Monday - Saturday<br>
                9:00 AM - 5:00 PM
            </p>

        </div>

    </div>

    <div class="footer">

        <p>All Copyright Reserved by W-Institute</p>

    </div>

</body>
</html>
