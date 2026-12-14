window.itecMidterms = [
  {
    "slug": "profile",
    "title": "Personal Profile Website",
    "posted": "Aug 23",
    "due": "Aug 23, 6:30 PM",
    "kind": "Activity",
    "items": [
      {
        "label": "Home",
        "problem": "Build a personal website with linked pages and a shared stylesheet. Introduce yourself with photos, social links and a table of academic details.",
        "image": "index.jpg",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Personal Profile</title>\n    <link rel=\"stylesheet\" href=\"style.css\">\n</head>\n<body>\n    <header>\n        <nav>\n            <a href=\"index.html\">Jake</a>\n            <a href=\"index.html\">Home</a>\n            <a href=\"contact.html\">Contact</a>\n            <a href=\"about.php\">About</a>\n        </nav>\n    </header>\n    <main>\n        <h1 style=\"display: flex; justify-content: center; align-items: center;\">Jake Roi B. Eloreta</h1>\n        <div class=\"welcomeLinks\">\n            <h2>Welcome to my Profile</h2>\n            <h3>Aspiring Full-Stack Developer and Project Manager</h3>\n            <p>Hello, I am <strong>Jake</strong> currently studying at <em>CSPC</em></p>\n        </div>\n        <div class=\"hyperlinks\">\n                <p>Check out my socials:</p>\n                <a href=\"https://github.com/veirubyte\">Github</a>\n                <a href=\"contact.html\">Contact</a>\n                <a href=\"mailto:eloretaj@gmail.com\">Email</a>\n        </div>\n        <div class=\"images\">\n            <figure>\n                <img src=\"images/pic1.jpeg\" alt=\"First Image\" width=\"500\" height=\"300\">\n                <figcaption>First Image</figcaption>\n            </figure>\n            <figure>\n                <img src=\"images/pic3.png\" alt=\"Third Image\" width=\"500\" height=\"300\">\n                <figcaption>Second Image</figcaption>        \n            </figure>\n            <figure>\n                <img src=\"images/pic2.jpeg\" alt=\"Second Image\" width=\"500\" height=\"300\">\n                <figcaption>Third Image</figcaption>\n            </figure>\n        </div>\n        <h2>Personal Information</h2>\n        <table>\n                <tr>\n                    <th colspan=\"2\">Basic Details</th> <!-- Merged Cell -->\n                </tr>\n                <tr>\n                    <td><strong>Location</strong></td>\n                    <td>Bula, Camarines Sur</td>\n                </tr>\n                <tr>\n                    <td><strong>Section</strong></td>\n                    <td>BSIT-3A</td>\n                </tr>\n                <tr>\n                    <td><strong>Academic Standing</strong></td>\n                    <td>President's Lister</td>\n                </tr>\n                <tr>\n                    <td><strong>Current Projects</strong></td>\n                    <td>SwiftPay, Agri-Link, CSPC Sabay App, Pawssion Website</td>\n                </tr>\n        </table>\n    </main>\n</body>\n</html>"
      },
      {
        "label": "About",
        "problem": "Show the current day of the week with PHP and turn a JavaScript array of tasks into a to-do list.",
        "image": "about.jpg",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Personal Profile</title>\n    <link rel=\"stylesheet\" href=\"style.css\">\n</head>\n<body>\n    <header>\n        <nav>\n            <a href=\"index.html\">Jake</a>\n            <a href=\"index.html\">Home</a>\n            <a href=\"contact.html\">Contact</a>\n            <a href=\"about.php\">About</a>\n        </nav>\n    </header>\n        <h1 style=\"display: flex; justify-content: center; align-items: center;\">About Me</h1>\n    <main>\n        <h2>Current Status</h2>\n        \n        <div style=\"background: #e3f2fd; padding: 10px; border-radius: 5px; margin-bottom: 20px;\">\n            <strong>What day is it today</strong>\n            <?php echo \" Today is \" . date(\"l\") . \". \"; ?>\n        </div>\n\n        <h2>My To-Do List</h2>\n        <ul id=\"todo-list\">\n        </ul>\n\n        <script>\n            const toDos = [\n                \"Order airport clothes as preparation for NPSC\",\n                \"Finish Contract for Client\",\n                \"Finish Sabay App\",\n                \"Finish concept paper for CEISSAFP Hackathon\"\n            ];\n\n            const listContainer = document.getElementById('todo-list');\n\n            toDos.forEach(function(task) {\n                const listItem = document.createElement('li');\n                listItem.textContent = task;\n                listContainer.appendChild(listItem);\n            });\n        </script>\n    </main>\n</body>\n</html>"
      },
      {
        "label": "Contact",
        "problem": "Build a contact form with required name and email fields, a choice of contact method, topics of interest, an inquiry type and a message.",
        "image": "contact.jpg",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Personal Profile</title>\n    <link rel=\"stylesheet\" href=\"style.css\">\n</head>\n<body>\n    <header>\n        <nav>\n            <a href=\"index.html\">Jake</a>\n            <a href=\"index.html\">Home</a>\n            <a href=\"contact.html\">Contact</a>\n            <a href=\"about.php\">About</a>\n        </nav>\n    </header>\n        <h1 style=\"display: flex; justify-content: center; align-items: center;\">Contact Form</h1>\n    <main>\n        <h2>Get in Touch</h2>\n        <form action=\"#\" method=\"POST\">\n            <div>\n                <label for=\"username\">Name:</label>\n                <input type=\"text\" id=\"username\" name=\"username\" required>\n            </div>\n\n            <div>\n                <label for=\"useremail\">Email Address:</label>\n                <input type=\"email\" id=\"useremail\" name=\"useremail\" required>\n            </div>\n\n            <div>\n                <label for=\"secretcode\">Password:</label>\n                <input type=\"password\" id=\"secretcode\" name=\"secretcode\">\n            </div>\n\n            <div>\n                <label>Preferred Contact Method:</label>\n                <input type=\"radio\" id=\"contact_email\" name=\"contact_method\" value=\"email\" checked>\n                <label for=\"contact_email\" style=\"display:inline; font-weight:normal;\">Email</label>\n                <input type=\"radio\" id=\"contact_phone\" name=\"contact_method\" value=\"phone\">\n                <label for=\"contact_phone\" style=\"display:inline; font-weight:normal;\">Phone</label>\n            </div>\n\n            <div>\n                <label>Topics of Interest:</label>\n                <input type=\"checkbox\" id=\"topic1\" name=\"topic[]\" value=\"collaboration\">\n                <label for=\"topic1\" style=\"display:inline; font-weight:normal;\">Project Collaboration</label><br>\n                \n                <input type=\"checkbox\" id=\"topic2\" name=\"topic[]\" value=\"manga\">\n                <label for=\"topic2\" style=\"display:inline; font-weight:normal;\">Manga Recommendations</label>\n            </div>\n\n            <div>\n                <label for=\"inquiry_type\">Inquiry Type:</label>\n                <select id=\"inquiry_type\" name=\"inquiry_type\">\n                    <option value=\"general\">General Question</option>\n                    <option value=\"freelance\">Freelance Work</option>\n                    <option value=\"feedback\">Feedback</option>\n                </select>\n            </div>\n\n            <div>\n                <label for=\"message\">Message:</label>\n                <textarea id=\"message\" name=\"message\" rows=\"5\" required></textarea>\n            </div>\n\n            <div>\n                <button type=\"submit\">Submit Form</button>\n            </div>\n\n        </form>\n    </main>\n</body>\n</htm"
      }
    ],
    "css": ":root {\n    --primary-color: #2563eb;\n    --dark-bg: #1e293b;\n    --light-bg: #f8fafc;\n    --text-main: #334155;\n    --white: #ffffff;\n}\n\n\nbody {\n    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;\n    margin: 0;\n    padding: 0;\n    background-color: var(--light-bg);\n    color: var(--text-main);\n    line-height: 1.6;\n}\n\n\nheader {\n    background-color: var(--dark-bg);\n    color: var(--white);\n    padding: 20px 40px;\n    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);\n}\n\n\nheader h1 {\n    text-align: center;\n    margin-top: 20px;\n    margin-bottom: 0;\n}\n\n\nnav {\n    display: flex;\n    align-items: center;\n    gap: 15px;\n}\n\n\nnav a {\n    color: var(--white);\n    text-decoration: none;\n    font-weight: 600;\n    padding: 8px 15px;\n    border-radius: 4px;\n    transition: background-color 0.3s;\n}\n\n\nnav a:hover {\n    background-color: var(--primary-color);\n}\n\n\nnav a:first-child {\n    margin-right: auto;\n    font-size: 2rem;\n    font-weight: 800;\n    padding: 0;\n    letter-spacing: 1px;\n}\n\n\nnav a:first-child:hover {\n    background-color: transparent;\n    color: #93c5fd;\n}\n\n\nmain {\n    max-width: 900px;\n    margin: 30px auto;\n    background: var(--white);\n    padding: 40px;\n    border-radius: 8px;\n    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);\n}\n\n\nh2, h3 {\n    color: var(--dark-bg);\n    margin-top: 0;\n}\n\n\n.welcomeLinks {\n    text-align: center;\n    margin-bottom: 30px;\n}\n\n\n.hyperlinks {\n    display: flex;\n    justify-content: center;\n    gap: 15px;\n    margin-bottom: 40px;\n    align-items: center;\n}\n\n\n.hyperlinks a {\n    background-color: var(--primary-color);\n    color: var(--white);\n    padding: 8px 18px;\n    text-decoration: none;\n    border-radius: 5px;\n    font-weight: bold;\n    transition: background 0.3s, transform 0.2s;\n}\n\n\n.hyperlinks a:hover {\n    background-color: #1d4ed8;\n    transform: translateY(-2px);\n}\n\n\n.images {\n    display: flex;\n    justify-content: space-between;\n    gap: 20px;\n    flex-wrap: wrap;\n    margin: 20px 0 40px 0;\n}\n\n\n.images figure {\n    margin: 0;\n    text-align: center;\n    flex: 1 1 250px;\n}\n\n\n.images img {\n    max-width: 100%;\n    height: auto;\n    border-radius: 8px;\n    box-shadow: 0 4px 6px rgba(0,0,0,0.1);\n    transition: transform 0.3s ease;\n}\n\n\n.images img:hover {\n    transform: scale(1.03);\n}\n\n\n.images figcaption {\n    margin-top: 10px;\n    font-size: 0.9em;\n    color: #64748b;\n    font-weight: 500;\n}\n\n\ntable {\n    width: 100%;\n    border-collapse: collapse;\n    margin-top: 20px;\n}\n\n\ntable th, table td {\n    padding: 12px 15px;\n    border: 1px solid #e2e8f0;\n    text-align: left;\n}\n\n\ntable th {\n    background-color: var(--dark-bg);\n    color: var(--white);\n    text-align: center;\n    font-size: 1.1em;\n}\n\n\ntable tr:nth-child(even) {\n    background-color: #f1f5f9;\n}\n\n\nform {\n    display: grid;\n    gap: 20px;\n}\n\n\nform div {\n    display: flex;\n    flex-direction: column;\n}\n\n\nlabel {\n    font-weight: bold;\n    margin-bottom: 5px;\n    color: var(--dark-bg);\n}\n\n\ninput[type=\"text\"],\ninput[type=\"email\"],\ninput[type=\"password\"],\nselect,\ntextarea {\n    padding: 12px;\n    border: 1px solid #cbd5e1;\n    border-radius: 5px;\n    font-family: inherit;\n    font-size: 1rem;\n    transition: border-color 0.3s;\n}\n\n\ninput[type=\"text\"]:focus,\ninput[type=\"email\"]:focus,\ninput[type=\"password\"]:focus,\nselect:focus,\ntextarea:focus {\n    outline: none;\n    border-color: var(--primary-color);\n}\n\n\nbutton[type=\"submit\"] {\n    background-color: var(--primary-color);\n    color: var(--white);\n    padding: 12px 20px;\n    border: none;\n    border-radius: 5px;\n    font-size: 1.1rem;\n    font-weight: bold;\n    cursor: pointer;\n    transition: background 0.3s;\n    margin-top: 10px;\n}\n\n\nbutton[type=\"submit\"]:hover {\n    background-color: #1d4ed8;\n}\n\n\n#todo-list {\n    list-style-type: none;\n    padding: 0;\n}\n\n\n#todo-list li {\n    background: #e2e8f0;\n    margin: 10px 0;\n    padding: 12px 15px;\n    border-radius: 5px;\n    font-weight: 500;\n}"
  },
  {
    "slug": "variables",
    "title": "PHP Variables, Arrays, Constants, and NULL",
    "posted": "Aug 30",
    "due": "Aug 30, 6:00 PM",
    "kind": "Activity",
    "items": [
      {
        "label": "Student profile",
        "problem": "Store student details as strings and numbers. Print the profile, loop through five classmates and three hobbies, define a school constant and use var_dump to show a value changing to NULL.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Php_Act</title>\n</head>\n<body>\n    <?php\n        //This is my full name, represented using a string\n        $fullName = \"Jake Roi B. Eloreta\";\n        //This is my program, represented using a string\n        $Course = \"Bachelor of Science in Information Technology\";\n        //This is my current year level, represented using a string\n        $yearLevel = \"3rd Year\";\n        //This is my current address, represented using a string\n        $address = \"Sagrada, Bula, Camarines Sur\";\n        //This is where I am going to school, represented using a string\n        $school = \"Camarines Sur Polytechnic Colleges\";\n        //This is my age, represented using an Numeric(Integer)\n        $age = 20;\n        //This is my current gwa, represented using an Numeric(Double)\n        $averageGrade = 1.24;\n        //This is my current student status, represented using a string\n        $studentStatus = \"Student\";\n\n        ECHO \"Name: \" .$fullName . \"<br>\";\n        echo \"Program/course: \" .$Course . \"<br>\";\n        EcHo \"Year-level: \" .$yearLevel . \"<br>\";\n        ECHO \"Address: \" .$address . \"<br>\";\n        echo \"School: \" .$school . \"<br>\";\n        EcHo \"Age: \" .$age . \"<br>\";\n        ECHO \"Average grade: \" .$averageGrade . \"<br>\";\n        echo \"Student status: \" .$studentStatus . \"<br>\";\n\n        print \"<br> Course: $Course <br>\";\n\n        $classmateNames = array(\n            \"EJ Alberto\",\n            \"Shey-Anne Priela\",\n            \"Daniela Orante\",\n            \"JP Rendon\",\n            \"Roselle Ramboyong\"\n        );\n        echo \"Name of 5 classmates: \";\n        foreach ($classmateNames as $name) {\n            echo \"<br>\" . $name;\n        }\n\n        define(\"school_name\", $school);\n        echo \"<br> <br> School Name: \" .school_name;\n\n        $hobbies = array(\n            \"Travelling\",\n            \"Developing Systems\",\n            \"Joining Events and Competitions\"\n        );\n        echo \"<br> <br> 3 Hobbies: \";\n        foreach ($hobbies as $hobby) {\n            echo \"<br>\" . $hobby;\n        }\n\n        $middleName = \"Biares\";\n        echo \"<br> <br>Middle Initial from: $middleName to \";\n        $middleName = null;\n        var_dump($middleName);\n    ?>\n</body>\n</html>",
        "output": "Name: Jake Roi B. Eloreta\nProgram/course: Bachelor of Science in Information Technology\nYear-level: 3rd Year\nAddress: Sagrada, Bula, Camarines Sur\nSchool: Camarines Sur Polytechnic Colleges\nAge: 20\nAverage grade: 1.24\nStudent status: Student\n\nCourse: Bachelor of Science in Information Technology\nName of 5 classmates:\nEJ Alberto\nShey-Anne Priela\nDaniela Orante\nJP Rendon\nRoselle Ramboyong\n\nSchool Name: Camarines Sur Polytechnic Colleges\n\n3 Hobbies:\nTravelling\nDeveloping Systems\nJoining Events and Competitions\n\nMiddle Initial from: Biares to NULL",
        "image": "variables.png",
        "note": "Reconstructed from the submitted code screenshot. The preview uses consistent capitalization for the course variable."
      }
    ]
  },
  {
    "slug": "operators",
    "title": "PHP Operators",
    "posted": "Sep 6",
    "due": "Sep 12",
    "kind": "Assignment",
    "items": [
      {
        "number": 1,
        "label": "Arithmetic operators",
        "problem": "Add, subtract, multiply and divide 1,500 and 375. Find the remainder and square 1,500.",
        "note": "The final line is labeled a ** b in the submission. The calculation uses a ** 2.",
        "image": "operators-1.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operarot 1</title>\n</head>\n<body>\n    <?php\n        $a = 1500;\n        $b = 375;\n\n        echo \"a + b = \" .  ($a + $b) . \"<br>\\n\";\n        echo \"a - b = \" .  ($a - $b) . \"<br>\\n\";\n        echo \"a * b = \" .  ($a * $b) . \"<br>\\n\";\n        echo \"a / b = \" .  ($a / $b) . \"<br>\\n\";\n        echo \"a % b = \" .  ($a % $b) . \"<br>\\n\";\n        echo \"a ** b = \" .  ($a ** 2) . \"<br>\\n\";\n    ?>\n</body>\n</html>",
        "output": "a + b = 1875\na - b = 1125\na * b = 562500\na / b = 4\na % b = 0\na ** b = 2250000"
      },
      {
        "number": 2,
        "label": "Assignment operators",
        "problem": "Start with 1,000. Add 250, subtract 500, multiply by 10, divide by 20 and take the remainder modulo 7. Print the value after each step.",
        "image": "operators-2.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operator 2</title>\n</head>\n<body>\n    <?php \n    $x = 1000;\n\n    echo \"Initial value: 1000 <br>\\n\";\n    echo \"After += 250: \" . ($x +=250) . \"<br>\\n\";\n    echo \"After -= 500: \" . ($x -=500) . \"<br>\\n\";\n    echo \"After *= 10: \" . ($x *=10) . \"<br>\\n\";\n    echo \"After /= 20: \" . ($x /=20) . \"<br>\\n\";\n    echo \"After %= 7: \" . ($x %=7) . \"<br>\\n\";\n    ?>\n</body>\n</html>",
        "output": "Initial value: 1000\nAfter += 250: 1250\nAfter -= 500: 750\nAfter *= 10: 7500\nAfter /= 20: 375\nAfter %= 7: 4"
      },
      {
        "number": 3,
        "label": "Comparison operators",
        "problem": "Compare the integer 500 with the string “500” and the number 750. Show how equality, strict equality, inequality and ordering treat the values.",
        "image": "operators-3.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operator 3</title>\n</head>\n<body>\n    <?php \n        $num1 = 500;\n        $num2 = \"500\";\n        $num3 = 750;\n\n        echo \"num1 == num2: \" . ($num1 == $num2 ? 'true' : 'false') . \"<br>\\n\";\n        echo \"num1 === num2: \" . ($num1 === $num2 ? 'true' : 'false') . \"<br>\\n\";\n        echo \"num1 != num3: \" . ($num1 != $num3 ? 'true' : 'false') . \"<br>\\n\";\n        echo \"num1 < num3: \" . ($num1 < $num3 ? 'true' : 'false') . \"<br>\\n\";\n        echo \"num1 >= num2: \" . ($num1 >= $num2 ? 'true' : 'false') . \"<br>\\n\";\n\n    ?>\n</body>\n</html>",
        "output": "num1 == num2: true\nnum1 === num2: false\nnum1 != num3: true\nnum1 < num3: true\nnum1 >= num2: true"
      },
      {
        "number": 4,
        "label": "Increment and decrement",
        "problem": "Start at 100 and compare the values printed before and after each prefix and postfix increment and decrement.",
        "note": "The submitted output skips the pre-decrement line. Its echo statement uses a comparison operator where the line break would normally be joined.",
        "image": "operators-4.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operator 4</title>\n</head>\n<body>\n    <?php \n        $count = 100;\n\n        echo \"Initial count: \" . $count . \"<br>\\n\";\n        echo \"Pre-increment: \" . (++$count) . \"<br>\\n\";     \n        $post_inc = $count++;\n        echo \"Post-increment: \" . $post_inc . \" (after increment: \" . $count . \")<br>\\n\"; \n        echo \"Pre-decrement: \" . (--$count) <\"<br>\\n\";\n        $post_dec = $count--;\n        echo \"Post-decrement: \" . $post_dec . \" (after decrement: \" . $count-- . \")<br>\\n\"\n    ?>\n</body>\n</html>",
        "output": "Initial count: 100\nPre-increment: 101\nPost-increment: 101 (after increment: 102)\nPost-decrement: 101 (after decrement: 100)"
      },
      {
        "number": 5,
        "label": "Logical operators",
        "problem": "Evaluate 500 > 200 and 1,000 < 300. Use their truth values to demonstrate AND, OR, NOT and exclusive OR.",
        "image": "operators-5.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operator 5</title>\n</head>\n<body>\n    <?php \n    $x = (500 > 200);\n    $y = (1000 < 300);\n\n    echo \"x && y : \" . ($x && $y ? 'true' : 'false') . \"<br>\\n\";\n    echo \"x || y : \" . ($x || $y ? 'true' : 'false') . \"<br>\\n\";\n    echo \"!x : \" . (!$x ? 'true' : 'false') . \"<br>\\n\";\n\n    if ($x xor $y) {\n        echo \"x xor y: true\";\n    }\n    else {\n        echo \"false\";\n    }\n\n    ?>\n</body>\n</html>",
        "output": "x && y : false\nx || y : true\n!x : false\nx xor y: true"
      },
      {
        "number": 6,
        "label": "String operators",
        "problem": "Join “Programming in ” and “PHP is powerful!” with the concatenation operator. Then append “PHP is fun!” to the same opening phrase with .=.",
        "image": "operators-6.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operator 6</title>\n</head>\n<body>\n    <?php \n        $str1 = \"Programming in \";\n        $str2 = \"PHP is powerful!\";\n\n        echo \"Concanetation: \" . $str1 . $str2 . \"<br>\\n\";\n        $str3 = \"Programming in \";\n        $str3 .= \"PHP is fun!\";\n        echo \"Concatenation Assignment: \" . $str3 . \"<br>\\n\";\n    ?>\n</body>\n</html>",
        "output": "Concanetation: Programming in PHP is powerful!\nConcatenation Assignment: Programming in PHP is fun!"
      },
      {
        "number": 7,
        "label": "Array operators",
        "problem": "Combine two keyed arrays of three colors each. Test whether the original arrays are equal and whether they are identical.",
        "image": "operators-7.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operator 7</title>\n</head>\n<body>\n    <?php \n        $arr1 = array(\"a\" => \"red\", \"b\" => \"green\", \"c\" => \"blue\");\n        $arr2 = array(\"d\" => \"yellow\", \"e\" => \"orange\", \"f\" => \"purple\");\n\n        $union = $arr1 + $arr2;\n\n        echo \"Union: \";\n        print_r($union);\n        echo \"<br>\\n\";\n\n        echo \"Equality: \" . ($arr1 == $arr2 ? 'true' : 'false') . \"<br>\\n\";\n        echo \"Identity: \" . ($arr1 === $arr2 ? 'true' : 'false') . \"<br>\\n\";\n    ?>\n</body>\n</html>",
        "output": "Union: Array ( [a] => red [b] => green [c] => blue [d] => yellow [e] => orange [f] => purple )\nEquality: false\nIdentity: false"
      },
      {
        "number": 8,
        "label": "Conditional assignment",
        "problem": "Use a ternary expression to fall back to Guest123 for an empty username, then use null coalescing for a null username.",
        "image": "operators-8.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Operator 8</title>\n</head>\n<body>\n    <?php\n    $user = \"\";\n    $default = \"Guest123\";\n\n    $tern_res = $user ?: $default;\n    echo \"Using Ternary: \" . $tern_res . \"<br>\\n\";\n\n    $user = null; \n\n    $null = $user ?? $default;\n    echo \"Using Null Coalescing: \" . $null . \"<br>\\n\";\n    ?>\n</body>\n</html>",
        "output": "Using Ternary: Guest123\nUsing Null Coalescing: Guest123"
      }
    ],
    "pdf": "operators.pdf"
  },
  {
    "slug": "intro",
    "title": "Intro to PHP",
    "posted": "Sep 13",
    "due": null,
    "kind": "Activity",
    "items": [
      {
        "number": 1,
        "label": "String manipulation",
        "problem": "Trim the spaces around “Welcome to PHP Programming!”, print both uppercase and lowercase versions and count the words.",
        "image": "intro-1.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Exercise 1</title>\n</head>\n<body>\n    <?php\n    $sentence = \" Welcome to PHP Programming! \";\n    $trimmed = trim($sentence);\n\n    echo \"Original: \" . $sentence . \"<br>\";\n    echo \"Trimmed: \" . $trimmed . \"<br>\";\n    echo \"Uppercase: \" . strtoupper($trimmed) . \"<br>\";\n    echo \"Lowercase: \" . strtolower($trimmed) . \"<br>\";\n    echo \"Word Count: \" . str_word_count($trimmed) . \"<br>\";\n    ?>\n</body>\n</html>",
        "output": "Original: Welcome to PHP Programming!\nTrimmed: Welcome to PHP Programming!\nUppercase: WELCOME TO PHP PROGRAMMING!\nLowercase: welcome to php programming!\nWord Count: 4"
      },
      {
        "number": 2,
        "label": "Concatenation and search",
        "problem": "Join Manila and Philippines with a comma and a space. Measure the string and find the starting position of “Philippines”.",
        "image": "intro-2.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Exercise 2</title>\n</head>\n<body>\n    <?php\n    $city = \"Manila\";\n    $country = \"Philippines\";\n\n    $location = $city . \", \" . $country;\n    $length = strlen($location);\n    $position = strpos($location, \"Philippines\");\n\n    echo \"Location: \" . $location . \"<br>\";\n    echo \"Length: \" . $length . \"<br>\";\n    echo \"\\\"Philippines\\\" found at position: \" . $position . \"<br>\";\n?>\n</body>\n</html>",
        "output": "Location: Manila, Philippines\nLength: 19\n\"Philippines\" found at position: 8"
      },
      {
        "number": 3,
        "label": "Number types",
        "problem": "Check whether 100 is an integer, 25.75 is a float and “500” is numeric. Convert the string to an integer and add it to 100.",
        "image": "intro-3.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Exercise 3</title>\n</head>\n<body>\n    <?php\n    $a = 100;\n    $b = 25.75;\n    $c = \"500\";\n\n    echo \"Is \\$a an integer? \" . (is_int($a) ? \"Yes\" : \"No\") . \"<br>\";\n    echo \"Is \\$b a float? \" . (is_float($b) ? \"Yes\" : \"No\") . \"<br>\";\n    echo \"Is \\$c numeric? \" . (is_numeric($c) ? \"Yes\" : \"No\") . \"<br>\";\n\n    $sum = $a + (int)$c;\n    echo \"\\$a + (int)\\$c = \" . $sum . \"<br>\";\n    ?>\n</body>\n</html>",
        "output": "Is $a an integer? Yes\nIs $b a float? Yes\nIs $c numeric? Yes\n$a + (int)$c = 600"
      },
      {
        "number": 4,
        "label": "Infinity and NaN",
        "problem": "Check whether 1.9e411 is infinite and whether acos(8) produces NaN.",
        "image": "intro-4.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Exercise 4</title>\n</head>\n<body>\n    <?php\n    $x = 1.9e411;\n    $y = acos(8);\n\n    echo \"Is \\$x infinite? \" . (is_infinite($x) ? \"Yes\" : \"No\") . \"<br>\";\n    echo \"Is \\$y NaN? \" . (is_nan($y) ? \"Yes\" : \"No\") . \"<br>\";\n    ?>\n</body>\n</html>",
        "output": "Is $x infinite? Yes\nIs $y NaN? Yes"
      },
      {
        "number": 5,
        "label": "Math functions",
        "problem": "Find the absolute value of −25 and the square root of 81. Round 12.49 and 12.51 to the nearest integer.",
        "image": "intro-5.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Exercise 5</title>\n</head>\n<body>\n    <?php\n    $num1 = -25;\n    $num2 = 81;\n\n    echo \"Absolute of -25: \" . abs($num1) . \"<br>\";\n    echo \"Square root of 81: \" . sqrt($num2) . \"<br>\";\n    echo \"Round 12.49: \" . round(12.49) . \"<br>\";\n    echo \"Round 12.51: \" . round(12.51) . \"<br>\";\n    ?>\n</body>\n</html>",
        "output": "Absolute of -25: 25\nSquare root of 81: 9\nRound 12.49: 12\nRound 12.51: 13"
      },
      {
        "number": 6,
        "label": "Random numbers and extrema",
        "problem": "Generate a random integer from 1 to 100. Find the minimum and maximum of 5, 10, −3, 45, 100 and 0.",
        "image": "intro-6.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Exercise 6</title>\n</head>\n<body>\n    <?php\n    $random_number = rand(1, 100);\n    $min_val = min(5, 10, -3, 45, 100, 0);\n    $max_val = max(5, 10, -3, 45, 100, 0);\n\n    echo \"Random number: \" . $random_number . \"<br>\";\n    echo \"Minimum: \" . $min_val . \"<br>\";\n    echo \"Maximum: \" . $max_val . \"<br>\";\n    ?>\n</body>\n</html>",
        "output": "Random number: 67\nMinimum: -3\nMaximum: 100"
      }
    ],
    "pdf": "intro.pdf"
  },
  {
    "slug": "conditions",
    "title": "Conditional Statements and Switch",
    "posted": "Sep 27",
    "due": "Sep 27, 6:00 PM",
    "kind": "Activity",
    "items": [
      {
        "number": 1,
        "label": "Voting eligibility",
        "problem": "Use if and else to decide whether a 17-year-old meets the voting age of 18.",
        "image": "conditions-1.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Condition1</title>\n</head>\n<body>\n    <?php\n        $age = 17;\n        if ($age >= 18){\n            echo \"You are eligible to vote.\";\n        }\n        else {\n            echo \"You are not eligible to vote.\";\n        }\n    ?>\n</body>\n</html>",
        "output": "You are not eligible to vote."
      },
      {
        "number": 2,
        "label": "Grade classification",
        "problem": "Classify a score of 85 using the cutoffs of 90 for Excellent, 80 for Very Good and 70 for Good. Lower scores need improvement.",
        "image": "conditions-2.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Condition2</title>\n</head>\n<body>\n    <?php \n        $score = 85;\n        if ($score >= 90) {\n            echo \"Excellent\";\n        }\n        else if ($score >= 80 && $score <= 89) {\n            echo \"Very Good\";\n        }\n        else if ($score >= 70 && $score <= 79) {\n            echo \"Good\";\n        }\n        else {\n            echo \"Needs Improvement\";\n        }\n    ?>\n</body>\n</html>",
        "output": "Very Good"
      },
      {
        "number": 3,
        "label": "Days of the week",
        "problem": "Use a switch to map 1 through 7 to Monday through Sunday. Test day 3 and include a fallback for invalid numbers.",
        "image": "conditions-3.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Switch1</title>\n</head>\n<body>\n    <?php\n        $day = 3;\n        switch ($day) {\n            case 1:\n                echo \"Monday\";\n                break;\n            case 2:\n                echo \"Tuesday\";\n                break;\n            case 3:\n                echo \"Wednesday\";\n                break;\n            case 4:\n                echo \"Thursday\";\n                break;\n            case 5:\n                echo \"Friday\";\n                break;\n            case 6:\n                echo \"Saturday\";\n                break;\n            case 7:\n                echo \"Sunday\";\n                break;\n            default:\n                echo \"Invalid day number.\";\n                break;\n        }\n    ?>\n</body>\n</html>",
        "output": "Wednesday"
      },
      {
        "number": 4,
        "label": "Simple calculator",
        "problem": "Use a switch to support addition, subtraction, multiplication and division. Test multiplication with 20 and 5.",
        "image": "conditions-4.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Switch2</title>\n</head>\n<body>\n    <?php \n        $num1 = 20;\n        $num2 = 5;\n        $operator = \"*\";\n\n        switch ($operator){\n            case \"+\":\n                $result = $num1 + $num2;\n                echo \"$num1 + $num2 = $result\";\n                break;\n            case \"-\":\n                $result = $num1 - $num2;\n                echo \"$num1 - $num2 = $result\";\n                break;\n            case \"*\":\n                $result = $num1 * $num2;\n                echo \"$num1 * $num2 = $result\";\n                break;\n            case \"/\":\n                $result = $num1 / $num2;\n                echo \"$num1 / $num2 = $result\";\n                break;\n        }\n\n    ?>\n</body>\n</html>",
        "output": "20 * 5 = 100"
      }
    ],
    "pdf": "conditions.pdf"
  },
  {
    "slug": "loops",
    "title": "Loops and Functions",
    "posted": "Sep 27",
    "due": "Sep 28",
    "kind": "Assignment",
    "items": [
      {
        "number": 5,
        "label": "Counting with a while loop",
        "problem": "Use a while loop to print 1 through 10, one number per line.",
        "image": "loops-5.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Loop1</title>\n</head>\n<body>\n    <?php \n        $x = 1;\n\n        while ($x <= 10){\n            echo $x . \"<br>\";\n            $x++;\n        }\n    ?>\n</body>\n</html>",
        "output": "1\n2\n3\n4\n5\n6\n7\n8\n9\n10"
      },
      {
        "number": 6,
        "label": "Multiplication table",
        "problem": "Use a for loop to display the seven times table, from 7 × 1 through 7 × 10.",
        "image": "loops-6.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Loop2</title>\n</head>\n<body>\n    <?php \n        $num = 7;\n        for ($multiples = 1; $multiples <= 10; $multiples++) {\n            echo \"$num x $multiples = \" . ($multiples * $num) . \"<br>\";\n        }\n    ?>\n</body>\n</html>",
        "output": "7 x 1 = 7\n7 x 2 = 14\n7 x 3 = 21\n7 x 4 = 28\n7 x 5 = 35\n7 x 6 = 42\n7 x 7 = 49\n7 x 8 = 56\n7 x 9 = 63\n7 x 10 = 70"
      },
      {
        "number": 7,
        "label": "Function parameters",
        "problem": "Write a greet function that welcomes a person to PHP programming. Call it with three different names.",
        "image": "loops-7.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Function1</title>\n</head>\n<body>\n    <?php \n        function greet($name){\n            echo \"Hello, $name! Welcome to PHP programming.<br>\";\n        }\n\n        greet(\"Alice\");\n        greet(\"Ben\");\n        greet(\"Carla\");\n    ?>\n</body>\n</html>",
        "output": "Hello, Alice! Welcome to PHP programming.\nHello, Ben! Welcome to PHP programming.\nHello, Carla! Welcome to PHP programming."
      },
      {
        "number": 8,
        "label": "Return values",
        "problem": "Write a sum function that returns the result of adding two numbers. Print three examples with different pairs.",
        "image": "loops-8.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Function2</title>\n</head>\n<body>\n    <?php \n        function sum($a, $b){\n            return $a + $b;\n        }\n\n        $num1 = 5;\n        $num2 = 10;\n        echo \"$num1 + $num2 = \" . sum($num1, $num2) . \"<br>\";\n\n        $num1 = 7;\n        $num2 = 13;\n        echo \"$num1 + $num2 = \" . sum($num1, $num2) . \"<br>\";\n\n        $num1 = 25;\n        $num2 = 75;\n        echo \"$num1 + $num2 = \" . sum($num1, $num2) . \"<br>\";\n    ?>\n</body>\n</html>",
        "output": "5 + 10 = 15\n7 + 13 = 20\n25 + 75 = 100"
      }
    ],
    "pdf": "loops.pdf"
  },
  {
    "slug": "arrays",
    "title": "Arrays",
    "posted": "Oct 4",
    "due": "Oct 4, 5:30 PM",
    "kind": "Activity",
    "items": [
      {
        "number": 9,
        "label": "Indexed array",
        "problem": "Store five classmates’ names in an indexed array. List each name on a separate line using foreach and show the total.",
        "image": "arrays-9.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Array1</title>\n</head>\n<body>\n    <?php \n        $classmates = array(\"EJ\", \"Shey\", \"Jhune\", \"Clariz\", \"Janel\");\n        echo \"Student Names: <br>\";\n        foreach ($classmates as $x){\n            echo \"$x <br>\";\n        }\n        echo \"<br>\";\n        echo \"Total Students: \" . count($classmates);\n    ?>\n</body>\n</html>",
        "output": "Student Names:\nEJ\nShey\nJhune\nClariz\nJanel\n\nTotal Students: 5"
      },
      {
        "number": 10,
        "label": "Associative array",
        "problem": "Store a student’s name, course, year level, age and address in an associative array. Use foreach to print each key and value.",
        "image": "arrays-10.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Array2</title>\n</head>\n<body>\n    <?php \n        $studInfo = array(\n            \"Name\" => \"Jake Roi Eloreta\",\n            \"Course\" => \"Bachelor of Science in Information Technology\",\n            \"Year Level\" => \"3\",\n            \"Age\" => \"20\",\n            \"Address\" => \"Sagrada, Bula, Camarines Sur\"\n        );\n        foreach ($studInfo as $key => $value){\n            echo $key . \": \" . $value . \"<br>\";\n        }\n    ?>\n</body>\n</html>",
        "output": "Name: Jake Roi Eloreta\nCourse: Bachelor of Science in Information Technology\nYear Level: 3\nAge: 20\nAddress: Sagrada, Bula, Camarines Sur"
      },
      {
        "number": 11,
        "label": "Hobbies",
        "problem": "List five hobbies from an array, then show how many there are and identify the first and last entries.",
        "image": "arrays-11.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Array3</title>\n</head>\n<body>\n    <?php \n        $hobbies = array(\"Gaming\", \"Reading\", \"Developing\", \"Travelling\", \"Doom-Scrolling\");\n        echo \"My Hobbies: <br>\";\n        foreach ($hobbies as $x){\n            echo \"$x <br>\";\n        }\n\n        echo \"<br> Total Hobbies: \".count($hobbies);\n        echo \"<br> First Hobby: \".$hobbies[0];\n        echo \"<br> Last Hobby: \".end($hobbies);\n    ?>\n</body>\n</html>",
        "output": "My Hobbies:\nGaming\nReading\nDeveloping\nTravelling\nDoom-Scrolling\n\nTotal Hobbies: 5\nFirst Hobby: Gaming\nLast Hobby: Doom-Scrolling"
      },
      {
        "number": 12,
        "label": "Grade conditions",
        "problem": "Loop through five student grades. Mark each grade of 75 or above as passed and each lower grade as failed.",
        "image": "arrays-12.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Array4</title>\n</head>\n<body>\n    <?php \n        $student = array(\n            \"Student 1\" => 85,\n            \"Student 2\" => 72,\n            \"Student 3\" => 90,\n            \"Student 4\" => 68,\n            \"Student 5\" => 78\n        );\n\n        foreach ($student as $x => $y){\n            if ($y >= 75){\n                echo $x . \": \" . $y . \" - \" . \"Passed <br>\";\n            }\n            else if($y <= 74) {\n                echo $x . \": \" . $y . \" - \" . \"Failed <br>\";\n            }\n            else {\n                echo \"Invalid\";\n            }\n        }\n\n\n    ?>\n</body>\n</html>",
        "output": "Student 1: 85 - Passed\nStudent 2: 72 - Failed\nStudent 3: 90 - Passed\nStudent 4: 68 - Failed\nStudent 5: 78 - Passed"
      },
      {
        "number": 13,
        "label": "Product total",
        "problem": "Use foreach to list five product prices and add them to a running total. Display the final amount.",
        "image": "arrays-13.png",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Array5</title>\n</head>\n<body>\n    <?php \n        $product = array(100, 250, 75, 300, 125);\n        $total = 0;\n        echo \"Product Prices: <br>\";\n        foreach ($product as $x){\n            echo \"$x <br>\";\n            $total = $total + $x;\n        }\n\n        echo \"<br> Total: \".$total;\n    ?>\n</body>\n</html>",
        "output": "Product Prices:\n100\n250\n75\n300\n125\n\nTotal: 850"
      }
    ],
    "pdf": "arrays.pdf"
  }
];
