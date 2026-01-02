<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="register.css">
</head>

<body>
    <div class="shipping">

        <h1>Shipping address</h1>
        <p>Contact information!</p>
        <form action="">
            <div class="name">

                <!-- <label for="text">First Name:</label> -->
                <input type="text" class="firstName" placeholder=" Enter First Name">
                <!-- <label for="text"> Second Name:</label> -->
                <input type="text" class="secondname" placeholder=" Enter name">
            </div><br><br>

            <!-- <label for="number">Date of birth:</label> -->
            <div class="details">

                <input type="number" class="birth" placeholder=" Date of birth"><br><br>
                <!-- <label for="number">Number:</label> -->
                <input type="number" class=" phoneNumber" id="phoneNumber" placeholder="Enter your phoneNumber"><br><br>
                <!-- <label for="text">Email:</label> -->
                <input type="text" class="Email" placeholder="Email"><br><br>
                <!-- <label for="text"> Address:</label> -->
                <input type="text" class="Address" placeholder=" Address (P.O)"><br><br>
                <!-- <label for="text">State:</label> -->
                <input type="text" name="city" id="city" placeholder="city"><br><br>
                <div class="cityy">
                    <div class="state">

                        <select name="state" id="state" class="state">
                            <option value="district">State</option>
                            <option value="state">Kerala</option>
                            <option value="tamilnadu">Tamilnadu</option>
                            <option value="karnataka">Karnataka</option>
                        </select>
                    </div>

                    <div class="district-container">
                        <select>
                            <option value="">District</option>
                            <option value="kasaragod">Kasaragod</option>
                            <option value="kannur">Kannur</option>
                            <option value="Vayanad">Vayanad</option>
                            <option value="Kozhikkod">Kozhikkod</option>
                            <option value="malappuram">Malappuram</option>
                            <option value="Palakkad">Palakkad</option>
                            <option value="Thrissur">Thrissur</option>
                            <option value="Idukki">Idukki</option>
                            <option value="Kollam">Kollam</option>
                            <option value="Alappuzha">Alappuzha</option>
                            <option value="Pathanamthitta">Pathanamthitta</option>
                            <option value="Kollam">Kolllam</option>
                            <option value="Thiruvananthapuram">Thiruvananthpuram</option>
                        </select><br><br>
                        <div class="pincode">
                            <input type="text" placeholder="Pincode">
                        </div>

                    </div>
                </div>
            </div>
            <div class="continue">
                <button type="submit">Continue shipping method</button>
            </div>




        </form>
    </div>


</body>

</html>