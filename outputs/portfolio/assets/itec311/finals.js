// ITEC 311 Finals & Final Project entries, ordered chronologically ascending here (reversed newest-first in course.js).
window.itecFinals = [
  {
    "slug": "forms",
    "title": "PHP Forms",
    "posted": "Oct 18",
    "due": "Oct 19, 8:00 AM",
    "kind": "Activity",
    "pdf": "finals/forms.pdf",
    "items": [
      {
        "number": 1,
        "label": "Simple form using POST",
        "problem": "Create an HTML form with a Student Name text field using method=\"POST\", then use PHP and $_POST on submission to display a personalized greeting.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Form 1</title>\n</head>\n<body>\n    <form action=\"Form1.php\" method=\"POST\">\n        Student Name: <input type=\"text\" name=\"name\"><br><br>\n        <input type=\"submit\" value=\"Submit\">\n    </form>\n\n    <?php\n    if ($_SERVER[\"REQUEST_METHOD\"] == \"POST\") {\n        echo \"<br>Hello, \" . htmlspecialchars($_POST[\"name\"]) . \"!\";\n    }\n    ?>\n</body>\n</html>",
        "output": "Student Name: [ Jake Roi B. Eloreta ]\n[Submit]\n\nHello, Jake Roi B. Eloreta!",
        "images": [
          {
            "src": "finals/forms-1-output.png",
            "label": "Browser output"
          },
          {
            "src": "finals/forms-1-code.png",
            "label": "Submitted code"
          }
        ],
        "note": "Sanitizes $_POST[\"name\"] with htmlspecialchars() before echoing the greeting."
      },
      {
        "number": 2,
        "label": "Form using GET",
        "problem": "Build an HTML form with a Search Keyword field using method=\"GET\", and use PHP and $_GET to display the submitted keyword.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Form 2</title>\n</head>\n<body>\n    <form action=\"Form2.php\" method=\"GET\">\n        Search Keyword: <input type=\"text\" name=\"keyword\"><br><br>\n        <input type=\"submit\" value=\"Search\">\n    </form>\n\n    <?php\n    if (isset($_GET[\"keyword\"])) {\n        echo \"<br>You searched for: \" . htmlspecialchars($_GET[\"keyword\"]);\n    }\n    ?>\n</body>\n</html>",
        "output": "Search Keyword: [ Baby ]\n[Search]\n\nYou searched for: Baby",
        "images": [
          {
            "src": "finals/forms-2-output.png",
            "label": "Browser output"
          },
          {
            "src": "finals/forms-2-code.png",
            "label": "Submitted code"
          }
        ],
        "note": "Appends ?keyword=... to the query string on submission via GET."
      },
      {
        "number": 3,
        "label": "Student registration form",
        "problem": "Create a registration form using POST with Full Name, Email Address, Password, Gender radio buttons, and a Course dropdown (at least three courses). Display all submitted details except the password.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Form 3</title>\n</head>\n<body>\n    <h2>Registration Form</h2>\n    <form action=\"Form3.php\" method=\"POST\">\n        Full Name: <input type=\"text\" name=\"fullname\"><br><br>\n        Email Address: <input type=\"email\" name=\"email\"><br><br>\n        Password: <input type=\"password\" name=\"pswd\"><br><br>\n        \n        Gender:\n        <input type=\"radio\" name=\"gender\" value=\"Male\" checked>Male\n        <input type=\"radio\" name=\"gender\" value=\"Female\">Female\n        <input type=\"radio\" name=\"gender\" value=\"Other\">Other<br><br>\n        \n        Course:\n        <select name=\"course\">\n            <option selected>BS Information Technology</option>\n            <option>BS Computer Science</option>\n            <option>BS Information Systems</option>\n        </select><br><br>\n        \n        <input type=\"submit\" value=\"Submit\">\n    </form>\n\n    <?php\n    if ($_SERVER[\"REQUEST_METHOD\"] == \"POST\") {\n        echo \"<h3>Registration Details</h3>\";\n        echo \"Full Name: \" . htmlspecialchars($_POST[\"fullname\"]) . \"<br>\";\n        echo \"Email Address: \" . htmlspecialchars($_POST[\"email\"]) . \"<br>\";\n        echo \"Gender: \" . htmlspecialchars($_POST[\"gender\"]) . \"<br>\";\n        echo \"Course: \" . htmlspecialchars($_POST[\"course\"]) . \"<br>\";\n    }\n    ?>\n</body>\n</html>",
        "output": "Registration Form\nFull Name:      Jake Roi B. Eloreta\nEmail Address:  jaeloreta@my.cspc.edu.ph\nPassword:       ••••••••\nGender:         (o) Male   ( ) Female   ( ) Other\nCourse:         [ BS Information Technology v ]\n[Submit]\n\nRegistration Details\nFull Name: Jake Roi B. Eloreta\nEmail Address: jaeloreta@my.cspc.edu.ph\nGender: Male\nCourse: BS Information Technology",
        "images": [
          {
            "src": "finals/forms-3-output.png",
            "label": "Browser output"
          },
          {
            "src": "finals/forms-3-code.png",
            "label": "Submitted code"
          }
        ],
        "note": "Excludes the submitted password field from the printed registration summary."
      },
      {
        "number": 4,
        "label": "Feedback form using textarea",
        "problem": "Create a POST feedback form collecting Student Name, Subject (dropdown), and Feedback (textarea), then display a confirmation and the submitted fields.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Form 4</title>\n</head>\n<body>\n    <form action=\"Form4.php\" method=\"POST\">\n        Student Name: <input type=\"text\" name=\"name\"><br><br>\n        \n        Subject:\n        <select name=\"subject\">\n            <option selected>PHP Programming</option>\n            <option>Web Systems and Technologies 2</option>\n            <option>Database Management Systems</option>\n        </select><br><br>\n        \n        Feedback:<br>\n        <textarea name=\"feedback\" rows=\"5\" cols=\"40\"></textarea><br><br>\n        \n        <input type=\"submit\" value=\"Submit Feedback\">\n    </form>\n\n    <?php\n    if ($_SERVER[\"REQUEST_METHOD\"] == \"POST\") {\n        echo \"<h3>Feedback Submitted Successfully!</h3>\";\n        echo \"Student Name: \" . htmlspecialchars($_POST[\"name\"]) . \"<br>\";\n        echo \"Subject: \" . htmlspecialchars($_POST[\"subject\"]) . \"<br>\";\n        echo \"Feedback: \" . htmlspecialchars($_POST[\"feedback\"]) . \"<br>\";\n    }\n    ?>\n</body>\n</html>",
        "output": "Student Name: [ Jake Roi B. Eloreta ]\nSubject:      [ Web Systems and Technologies 2 v ]\nFeedback:     [ Very nice subject ]\n[Submit Feedback]\n\nFeedback Submitted Successfully!\nStudent Name: Jake Roi B. Eloreta\nSubject: Web Systems and Technologies 2\nFeedback: Very nice subject",
        "images": [
          {
            "src": "finals/forms-4-output.png",
            "label": "Browser output"
          },
          {
            "src": "finals/forms-4-code.png",
            "label": "Submitted code"
          }
        ]
      },
      {
        "number": 5,
        "label": "Form with checkboxes",
        "problem": "Provide at least four programming interest checkboxes (PHP, Java, Python, JavaScript) submitted via POST and display only the options checked by the student.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Form 5</title>\n</head>\n<body>\n    <form action=\"Form5.php\" method=\"POST\">\n        Select your programming interests:<br>\n        <input type=\"checkbox\" name=\"choice[]\" value=\"PHP\">PHP <br>\n        <input type=\"checkbox\" name=\"choice[]\" value=\"Java\">Java <br>\n        <input type=\"checkbox\" name=\"choice[]\" value=\"Python\">Python <br>\n        <input type=\"checkbox\" name=\"choice[]\" value=\"JavaScript\">JavaScript <br><br>\n        \n        <input type=\"submit\" value=\"Submit\">\n    </form>\n\n    <?php\n    if ($_SERVER[\"REQUEST_METHOD\"] == \"POST\") {\n        echo \"<h3>Your Selected Programming Interests:</h3>\";\n        if (!empty($_POST[\"choice\"])) {\n            foreach ($_POST[\"choice\"] as $interest) {\n                echo htmlspecialchars($interest) . \"<br>\";\n            }\n        } else {\n            echo \"No programming interests selected.\";\n        }\n    }\n    ?>\n</body>\n</html>",
        "output": "Select your programming interests:\n[x] PHP   [ ] Java   [x] Python   [x] JavaScript\n[Submit]\n\nYour Selected Programming Interests:\nPHP\nPython\nJavaScript",
        "images": [
          {
            "src": "finals/forms-5-output.png",
            "label": "Browser output"
          },
          {
            "src": "finals/forms-5-code.png",
            "label": "Submitted code"
          }
        ],
        "note": "Uses array naming (name=\"choice[]\") so multiple checked options are iterated cleanly in PHP."
      },
      {
        "number": 6,
        "label": "Form validation and safe output",
        "problem": "Create a required Full Name POST form that validates empty input on the server (\"Please enter your name.\") and greets valid input safely using htmlspecialchars().",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Form 6</title>\n</head>\n<body>\n    <form method=\"POST\" action=\"<?php echo htmlspecialchars($_SERVER[\"PHP_SELF\"]);?>\">\n        Full Name: <input type=\"text\" name=\"fullname\" required><br><br>\n        <input type=\"submit\" value=\"Submit\">\n    </form>\n\n    <?php\n    if ($_SERVER[\"REQUEST_METHOD\"] == \"POST\") {\n        $fullname = trim($_POST[\"fullname\"]);\n        \n        if (empty($fullname)) {\n            echo \"<br>Please enter your name.\";\n        } else {\n            echo \"<br>Welcome, \" . htmlspecialchars($fullname) . \"!\";\n        }\n    }\n    ?>\n</body>\n</html>",
        "output": "── Valid Name Submitted ──\nFull Name: [ Jake ]   [Submit]\nWelcome, Jake!\n\n── Whitespace / Empty Submission Reaches PHP ──\nFull Name: [      ]   [Submit]\nPlease enter your name.",
        "images": [
          {
            "src": "finals/forms-6-valid.png",
            "label": "Valid input"
          },
          {
            "src": "finals/forms-6-empty.png",
            "label": "Empty check"
          },
          {
            "src": "finals/forms-6-code.png",
            "label": "Submitted code"
          }
        ],
        "note": "Pairs HTML5 required validation with server-side trim() + empty() check and htmlspecialchars() escaping."
      }
    ]
  },
  {
    "slug": "date-handling-include",
    "title": "PHP Date & Time, File Handling, and Include",
    "posted": "Oct 25",
    "due": "Oct 25, 6:00 PM",
    "kind": "Activity",
    "pdf": "finals/date-handling-include.pdf",
    "items": [
      {
        "number": 1,
        "label": "Display the current date",
        "problem": "Use PHP date() to display the current date on separate lines in YYYY/MM/DD, YYYY.MM.DD, and YYYY-MM-DD formats, followed by the day of the week.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Date1.php</title>\n</head>\n<body>\n    <?php\n    echo \"Today is \" . date(\"Y/m/d\") . \"<br>\";\n    echo \"Today is \" . date(\"Y.m.d\") . \"<br>\";\n    echo \"Today is \" . date(\"Y-m-d\") . \"<br>\";\n    echo \"Today is \" . date(\"l\");\n    ?>\n</body>\n</html>",
        "output": "Today is 2026/10/24\nToday is 2026.10.24\nToday is 2026-10-24\nToday is Saturday",
        "image": "finals/date-1.png"
      },
      {
        "number": 2,
        "label": "Display the current time",
        "problem": "Display the current 12-hour time with hours, minutes, seconds, and AM/PM indicator preceded by \"The current time is:\".",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Date2.php\n    </title>\n</head>\n<body>\n    <?php\n    date_default_timezone_set(\"Asia/Manila\");\n    echo \"The current time is: \" . date(\"h:i:sa\");\n    ?>\n</body>\n</html>",
        "output": "The current time is: 04:31:51am",
        "image": "finals/date-2.png",
        "note": "Configures Asia/Manila timezone with date_default_timezone_set() before formatting h:i:sa."
      },
      {
        "number": 3,
        "label": "Create a specific date and time",
        "problem": "Use mktime() to build a Unix timestamp for August 12, 2024 at 11:14:54 AM in variable $d, and format it as YYYY-MM-DD HH:MM:SS.",
        "source": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Date3.php</title>\n</head>\n<body>\n    <?php\n    $d = mktime(11, 14, 54, 8, 12, 2024);\n    echo \"Created date is \" . date(\"Y-m-d H:i:s\", $d);\n    ?>\n</body>\n</html>",
        "output": "Created date is 2024-08-12 11:14:54",
        "image": "finals/date-3.png"
      },
      {
        "number": 4,
        "label": "Include a footer file",
        "problem": "Display a homepage heading and paragraph, then insert footer.php with include so the copyright ending year updates automatically via date(\"Y\").",
        "source": "/* ── Include1.php ── */\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Include1.php</title>\n</head>\n<body>\n    <h1>Welcome to My Website!</h1>\n    <p>This is my homepage.</p>\n    <?php \n    include 'footer.php'; \n    ?>\n</body>\n</html>\n\n/* ── footer.php ── */\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>footer.php</title>\n</head>\n<body>\n    <?php\n    echo \"<p>Copyright &copy; 2020-\" . date(\"Y\") . \"</p>\";\n    ?>\n</body>\n</html>",
        "output": "Welcome to My Website!\n\nThis is my homepage.\n\nCopyright © 2020-2026",
        "image": "finals/include-1.png"
      },
      {
        "number": 5,
        "label": "Compare include and require",
        "problem": "Declare $color = \"blue\" and $car = \"Toyota\", test include vs. require when optional.php is missing and when it exists, and record your observation.",
        "source": "/* ── Include2.php ── */\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Include2.php</title>\n</head>\n<body>\n    <?php\n    $color = \"blue\";\n    $car = \"Toyota\";\n\n    require 'optional.php';\n    echo \"I have a $color $car.\";\n    ?>\n</body>\n</html>\n\n/* ── optional.php ── */\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>optional.php</title>\n</head>\n<body>\n    <?php\n    echo \"<p>Observation: When optional.php did not exist, using include only showed a warning (E_WARNING) and the script still continued to display 'I have a blue Toyota.' When require was used while the file was missing, it produced a fatal error (E_COMPILE_ERROR) and stopped the script completely. Once optional.php was created and located, both include and require ran smoothly without any errors.</p>\";\n    ?>\n</body>\n</html>",
        "output": "1. Missing optional.php with include:\n   Warning: include(optional.php): Failed to open stream...\n   I have a blue Toyota.   (script continues)\n\n2. Missing optional.php with require:\n   Fatal error: Uncaught Error: Failed opening required 'optional.php'...\n   (execution halts immediately)\n\n3. Existing optional.php (include & require):\n   Observation: When optional.php did not exist, using include only showed a warning\n   (E_WARNING) and the script still continued to display 'I have a blue Toyota.'\n   When require was used while the file was missing, it produced a fatal error\n   (E_COMPILE_ERROR) and stopped the script completely. Once optional.php was created\n   and located, both include and require ran smoothly without any errors.\n\n   I have a blue Toyota.",
        "images": [
          {
            "src": "finals/include-2-1.png",
            "label": "include (missing)"
          },
          {
            "src": "finals/include-2-2.png",
            "label": "require (missing)"
          },
          {
            "src": "finals/include-2-3.png",
            "label": "include (exists)"
          },
          {
            "src": "finals/include-2-4.png",
            "label": "require (exists)"
          }
        ],
        "note": "Four captured browser runs compare missing vs. present optional.php under both include and require."
      },
      {
        "number": 6,
        "label": "Read a text file",
        "problem": "Create students.txt listing Majoy, Joan, Carla, and David on separate lines, then open (\"r\"), read with fread() and filesize(), display the contents, and close the file.",
        "source": "/* ── File1.php ── */\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>File1.php</title>\n</head>\n<body>\n    <?php\n    $myfile = fopen(\"students.txt\", \"r\") or die(\"Unable to open file!\");\n    echo nl2br(fread($myfile, filesize(\"students.txt\")));\n    fclose($myfile);\n    ?>\n</body>\n</html>\n\n/* ── students.txt ── */\nMajoy\nJoan\nCarla\nDavid",
        "output": "Majoy\nJoan\nCarla\nDavid",
        "image": "finals/file-1.png",
        "note": "Uses nl2br() so line breaks from students.txt render visibly in HTML."
      },
      {
        "number": 7,
        "label": "Write to a text file",
        "problem": "Open names.txt in write mode (\"w\"), write \"John Dave\" and \"Jane Dee\" on separate lines using fwrite(), and close the handle with fclose().",
        "source": "/* ── File2.php ── */\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>File2.php</title>\n</head>\n<body>\n    <?php\n    $myfile = fopen(\"names.txt\", \"w\") or die(\"Unable to open file!\");\n    $txt = \"John Dave\\n\";\n    fwrite($myfile, $txt);\n    $txt = \"Jane Dee\\n\";\n    fwrite($myfile, $txt);\n    fclose($myfile);\n    ?>\n</body>\n</html>\n\n/* ── Resulting names.txt (after File2.php) ── */\nJohn Dave\nJane Dee",
        "output": "File written cleanly to names.txt (\"w\" mode):\nJohn Dave\nJane Dee",
        "image": "finals/file-2.png",
        "note": "File2.php opens names.txt in write (\"w\") mode to write the initial two names. Note: the screenshot file included in the original submission ZIP captured Date2.php; File3.php shows the updated names.txt alongside File2's lines."
      },
      {
        "number": 8,
        "label": "Append text to a file",
        "problem": "Open names.txt in append mode (\"a\"), write \"Mickey Mouse\" and \"Minnie Mouse\" to the end without overwriting earlier records, then close and inspect names.txt.",
        "source": "/* ── File3.php ── */\n<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>File3.php</title>\n</head>\n<body>\n    <?php\n    $myfile = fopen(\"names.txt\", \"a\") or die(\"Unable to open file!\");\n    $txt = \"Mickey Mouse\\n\";\n    fwrite($myfile, $txt);\n    $txt = \"Minnie Mouse\\n\";\n    fwrite($myfile, $txt);\n    fclose($myfile);\n    ?>\n</body>\n</html>\n\n/* ── names.txt (after File3.php) ── */\nJohn Dave\nJane Dee\nMickey Mouse\nMinnie Mouse",
        "output": "Contents of names.txt after appending:\nJohn Dave\nJane Dee\nMickey Mouse\nMinnie Mouse",
        "image": "finals/file-3.png"
      }
    ]
  },
  {
    "slug": "upload-cookies-sessions-js",
    "title": "PHP File Upload, Cookies, Sessions & Intro to JavaScript",
    "posted": "Nov 15",
    "due": "Nov 15, 10:00 PM · Edited Nov 16",
    "kind": "Activity",
    "pdf": "finals/upload-cookies-sessions-js.pdf",
    "items": [
      {
        "number": 1,
        "label": "Uploading a file",
        "problem": "Create a multipart/form-data POST form with file input name=\"myfile\" and verify upload status in PHP after submission.",
        "source": "<!DOCTYPE html>\n<html>\n<head>\n    <title>Upload1.php</title>\n</head>\n<body>\n\n    <form action=\"\" method=\"POST\" enctype=\"multipart/form-data\">\n        Select a file: \n        <input type=\"file\" name=\"myfile\">\n        <input type=\"submit\" name=\"submit\" value=\"Upload\">\n    </form>\n\n    <?php\n    if (isset($_POST[\"submit\"])) {\n        if (isset($_FILES[\"myfile\"]) && $_FILES[\"myfile\"][\"error\"] == 0) {\n            echo \"<br>File uploaded successfully!\";\n        } else {\n            echo \"<br>Please select a file to upload.\";\n        }\n    }\n    ?>\n\n</body>\n</html>",
        "output": "Select a file: [Choose File] ACTIVITY_...ASCRIPT.pdf  [Upload]\n\nFile uploaded successfully!",
        "image": "finals/upload-1.png",
        "note": "Checks $_FILES[\"myfile\"][\"error\"] == 0 and prompts the user if no file was selected."
      },
      {
        "number": 2,
        "label": "Creating and displaying cookies",
        "problem": "Set a cookie named \"student\" with value \"Johnyy\", path \"/\", and a 1-hour lifetime, then check $_COOKIE with isset() and print its name and value.",
        "source": "<?php\n    $cookie_name = \"student\";\n    $cookie_value = \"Johnyy\";\n\n    setcookie($cookie_name, $cookie_value, time() + 3600, \"/\");\n?>\n<!DOCTYPE html>\n<html>\n<head>\n    <title>Cookie1.php</title>\n</head>\n<body>\n\n    <?php\n        if (isset($_COOKIE[$cookie_name])) {\n            echo \"Cookie Name: \" . $cookie_name . \"<br>\";\n            echo \"Cookie Value: \" . $_COOKIE[$cookie_name];\n        } else {\n            echo \"Cookie Name: \" . $cookie_name . \"<br>\";\n            echo \"Cookie Value: \" . $cookie_value;\n        }\n    ?>\n\n</body>\n</html>",
        "output": "Cookie Name: student\nCookie Value: Johnyy",
        "image": "finals/cookie-1.png",
        "note": "Calls setcookie() before <!DOCTYPE html> so response headers are sent cleanly; falls back on first visit until reload."
      },
      {
        "number": 3,
        "label": "Deleting a cookie",
        "problem": "Create cookie \"username\" (\"Maria\"), display its value, delete it using setcookie() with a past expiration time, and confirm deletion with isset().",
        "source": "<?php\n    $cookie_name = \"username\";\n    $cookie_value = \"Maria\";\n\n    setcookie($cookie_name, $cookie_value, time() + 3600, \"/\");\n\n    setcookie($cookie_name, \"\", time() - 3600, \"/\");\n?>\n<!DOCTYPE html>\n<html>\n<head>\n    <title>Cookie2.php</title>\n</head>\n<body>\n\n    <?php\n        echo \"Cookie Value: \" . $cookie_value . \"<br>\";\n\n        if (!isset($_COOKIE[$cookie_name])) {\n            echo \"Cookie has been deleted.\";\n        } else {\n            echo \"Cookie still exists: \" . $_COOKIE[$cookie_name];\n        }\n    ?>\n\n</body>\n</html>",
        "output": "Cookie Value: Maria\nCookie has been deleted.",
        "image": "finals/cookie-2.png",
        "note": "Expires the cookie with time() - 3600 so subsequent requests no longer receive $_COOKIE[\"username\"]."
      },
      {
        "number": 4,
        "label": "Creating and displaying session variables",
        "problem": "Start a PHP session with session_start(), assign favcolor = \"green\", favanimal = \"cat\", and username = \"Johnny\", and echo all values.",
        "source": "<?php\n    session_start();\n?>\n<!DOCTYPE html>\n<html>\n<head>\n    <title>Session1.php</title>\n</head>\n<body>\n\n    <?php\n        $_SESSION[\"favcolor\"] = \"green\";\n        $_SESSION[\"favanimal\"] = \"cat\";\n        $_SESSION[\"username\"] = \"Johnny\";\n\n        echo \"Session variables are set.<br><br>\";\n        echo \"Username: \" . $_SESSION[\"username\"] . \"<br>\";\n        echo \"Favorite Color: \" . $_SESSION[\"favcolor\"] . \"<br>\";\n        echo \"Favorite Animal: \" . $_SESSION[\"favanimal\"];\n    ?>\n\n</body>\n</html>",
        "output": "Session variables are set.\n\nUsername: Johnny\nFavorite Color: green\nFavorite Animal: cat",
        "image": "finals/session-1.png"
      },
      {
        "number": 5,
        "label": "Unsetting and destroying a session",
        "problem": "Set username = \"Marya\" and course = \"BSIT\", print them before cleanup, call session_unset() and session_destroy(), and verify that session variables are cleared.",
        "source": "<?php\n    session_start();\n?>\n<!DOCTYPE html>\n<html>\n<head>\n    <title>Session2.php</title>\n</head>\n<body>\n\n    <?php\n        $_SESSION[\"username\"] = \"Marya\";\n        $_SESSION[\"course\"] = \"BSIT\";\n\n        echo \"BEFORE DESTROYING THE SESSION<br>\";\n        echo \"Username: \" . $_SESSION[\"username\"] . \"<br>\";\n        echo \"Course: \" . $_SESSION[\"course\"] . \"<br><br>\";\n\n        session_unset();\n        session_destroy();\n\n        echo \"AFTER DESTROYING THE SESSION<br>\";\n        if (!isset($_SESSION[\"username\"]) && !isset($_SESSION[\"course\"])) {\n            echo \"Session has been destroyed.\";\n        }\n    ?>\n\n</body>\n</html>",
        "output": "BEFORE DESTROYING THE SESSION\nUsername: Marya\nCourse: BSIT\n\nAFTER DESTROYING THE SESSION\nSession has been destroyed.",
        "image": "finals/session-2.png"
      },
      {
        "number": 6,
        "label": "JavaScript pop-up boxes",
        "problem": "Build an HTML page titled \"JavaScript Pop-up Boxes\" with three buttons demonstrating alert() (\"Show Alert\"), prompt() (\"Enter Your Name\"), and confirm() (\"Confirm Action\" updating the page for OK or Cancel).",
        "source": "<!DOCTYPE html>\n<html>\n<head>\n    <title>JavaScript1.html</title>\n</head>\n<body>\n\n    <h1>JavaScript Pop-up Boxes</h1>\n\n    <button onclick=\"showAlert()\">Show Alert</button>\n    <button onclick=\"enterName()\">Enter Your Name</button>\n    <button onclick=\"confirmAction()\">Confirm Action</button>\n\n    <p id=\"greetingText\"></p>\n    <p id=\"confirmText\"></p>\n\n    <script>\n        function showAlert() {\n            alert(\"Welcome to JavaScript Pop-up Boxes!\");\n        }\n\n        function enterName() {\n            var userName = prompt(\"Please enter your name:\");\n            if (userName != null && userName != \"\") {\n                document.getElementById(\"greetingText\").innerHTML = \"Hello, \" + userName + \"! Welcome to JavaScript!\";\n            }\n        }\n\n        function confirmAction() {\n            var userChoice = confirm(\"Do you want to continue?\");\n            if (userChoice == true) {\n                document.getElementById(\"confirmText\").innerHTML = \"You clicked OK.\";\n            } else {\n                document.getElementById(\"confirmText\").innerHTML = \"You clicked Cancel.\";\n            }\n        }\n    </script>\n\n</body>\n</html>",
        "output": "Heading: JavaScript Pop-up Boxes\nButtons: [Show Alert] [Enter Your Name] [Confirm Action]\n\n• Show Alert      -> dialog: \"Welcome to JavaScript Pop-up Boxes!\"\n• Enter Your Name -> prompt input \"Jake Roi Eloreta\"\n                     page text: \"Hello, Jake Roi Eloreta! Welcome to JavaScript!\"\n• Confirm Action  -> dialog: \"Do you want to continue?\"\n                     OK -> \"You clicked OK.\"  |  Cancel -> \"You clicked Cancel.\"",
        "images": [
          {
            "src": "finals/js-1-1.png",
            "label": "Alert box"
          },
          {
            "src": "finals/js-1-2.png",
            "label": "Prompt box"
          },
          {
            "src": "finals/js-1-3.png",
            "label": "Greeting"
          },
          {
            "src": "finals/js-1-4.png",
            "label": "Confirm box"
          },
          {
            "src": "finals/js-1-5.png",
            "label": "OK result"
          },
          {
            "src": "finals/js-1-6.png",
            "label": "Cancel result"
          }
        ],
        "note": "Six browser screenshots capture every dialog state and resulting DOM update."
      }
    ]
  },
  {
    "slug": "final-project",
    "title": "Dynamic Portfolio Website",
    "posted": "Dec 14",
    "due": "Final Project · 50% of Finals Grade",
    "kind": "Final Project",
    "itemKind": "Module",
    "itemUnit": "modules",
    "pdf": "finals/final-project.pdf",
    "items": [
      {
        "number": 1,
        "label": "Public frontend & interactive user experience",
        "problem": "Design and build a database-driven portfolio frontend featuring the Mayon scroll hero, interactive lanyard identity card with scannable social QRs, dual counter-moving technology carousels, 8 dedicated pages, project bookmarking for signed-in visitors, and contact inbox delivery.",
        "source": "/* ── index.php (Mayon Parallax Intro Hero) ── */\n<?php\ndeclare(strict_types=1);\nrequire __DIR__.'/includes/public.php';\n$site = [\n    'owner_name' => $profile['name'],\n    'hero_title' => $profile['welcome'],\n    'scroll_cue' => 'Scroll to explore',\n    'assets' => [\n        'bg' => 'assets/bg-mayon-city.jpg',\n        'subject' => 'assets/subject.png',\n        'fg_left' => 'assets/fg-left.png',\n        'fg_right' => 'assets/fg-right.png',\n    ],\n];\n\n// Keep the editable heading as plain text. Emphasize its final word.\n$titleWords = explode(' ', trim($site['hero_title']));\n$lastWord = array_pop($titleWords);\npublicHeader('home');\n?>\n    <header id=\"top\" class=\"track\">\n        <div class=\"stage\">\n            <div class=\"scene\" role=\"img\" aria-label=\"<?= e($site['owner_name']) ?> looking across the city lights toward Mayon Volcano at night\">\n                <div class=\"distance\">\n                    <img class=\"city\" src=\"<?= e($site['assets']['bg']) ?>\" alt=\"\" fetchpriority=\"high\">\n                    <canvas aria-hidden=\"true\"></canvas>\n                </div>\n                <img class=\"subject\" src=\"<?= e($site['assets']['subject']) ?>\" alt=\"\">\n                <img class=\"roof left\" src=\"<?= e($site['assets']['fg_left']) ?>\" alt=\"\">\n                <img class=\"roof right\" src=\"<?= e($site['assets']['fg_right']) ?>\" alt=\"\">\n                <div class=\"grade\"></div>\n                <div class=\"grain\"></div>\n            </div>\n\n            <div class=\"intro\">\n                <span class=\"intro-glow\" aria-hidden=\"true\"></span>\n                <div class=\"ornament\" aria-hidden=\"true\">\n                    <svg viewBox=\"0 0 50 26\">\n                        <path d=\"M25 0C26.2 10 27.6 11.6 36 13 27.6 14.4 26.2 16 25 26 23.8 16 22.4 14.4 14 13 22.4 11.6 23.8 10 25 0Z\"/>\n                        <path d=\"M4 9 5 12 8 13 5 14 4 17 3 14 0 13 3 12ZM46 9 47 12 50 13 47 14 46 17 45 14 42 13 45 12Z\"/>\n                    </svg>\n                </div>\n                <p class=\"intro-kicker\"><?= e($site['owner_name']) ?></p>\n                <h1><?= e(implode(' ', $titleWords)) ?> <em><?= e($lastWord) ?></em></h1>\n\n/* ── includes/home.php (Flippable/Draggable ID Pass, QR Links & Module Tiles) ── */\n                <div class=\"id-card\" tabindex=\"0\" role=\"group\" aria-roledescription=\"draggable card\" aria-label=\"Interactive ID card for <?= e($profile['name']) ?>. Drag to swing it, or press Enter or click to flip it over.\">\n                    <span class=\"badge-clip\" aria-hidden=\"true\"><i></i></span>\n                    <div class=\"id-card-inner\">\n                        <div class=\"id-face id-front\">\n                            <span class=\"id-slot\" aria-hidden=\"true\"></span>\n                            <div class=\"id-top\">\n                                <span class=\"id-brand\"><?= mark() ?><span class=\"id-tag\">Identity Pass</span></span>\n                                <span class=\"id-star\"><?= $star ?></span>\n                            </div>\n                            <div class=\"id-photo-frame\">\n                                <img src=\"assets/id-portrait.jpg\" width=\"819\" height=\"1024\" alt=\"Portrait of <?= e($profile['name']) ?>\" draggable=\"false\" decoding=\"async\">\n                            </div>\n                            <div class=\"id-caption\"><span><?= e($profile['name']) ?></span><small>BS in Information Technology</small></div>\n                            <span class=\"id-glare\" aria-hidden=\"true\"></span>\n                        </div>\n                        <div class=\"id-face id-back\" aria-hidden=\"true\">\n                            <span class=\"id-slot\" aria-hidden=\"true\"></span>\n                            <div class=\"id-top\">\n                                <span class=\"id-brand\"><?= mark() ?><span class=\"id-tag\">Verified Credentials</span></span>\n                                <span class=\"id-cue-mini\">Flip <i aria-hidden=\"true\">↺</i></span>\n                            </div>\n                            <dl class=\"id-details\">\n                                <div><dt>Program</dt><dd>BS in Information Technology</dd></div>\n                                <div><dt>Currently studying</dt><dd>Camarines Sur Polytechnic Colleges</dd></div>\n                                <div><dt>Location</dt><dd><?= e($profile['location']) ?></dd></div>\n                            </dl>\n                            <p class=\"id-scan\">Scan to connect</p>\n                            <div class=\"id-qrs\">\n                                <?php foreach (['linkedin'=>'LinkedIn','facebook'=>'Facebook'] as $network=>$name): if (!empty($profile[$network])): ?>\n                                    <div class=\"qr-box\">\n                                        <?= qrSvg($profile[$network], 'Scan to open '.$name.' profile') ?>\n                                        <a class=\"qr-link\" href=\"<?= e($profile[$network]) ?>\" target=\"_blank\" rel=\"noopener noreferrer\" tabindex=\"-1\"><?= $name ?> <span aria-hidden=\"true\">↗</span></a>\n                                    </div>\n                                <?php endif; endforeach ?>\n                            </div>\n                            <span class=\"id-glare\" aria-hidden=\"true\"></span>\n                        </div>\n                    </div>\n                </div>\n\n/* ── save.php (Bookmark Toggle for Signed-In Visitors) ── */\n<?php\ndeclare(strict_types=1);\nrequire __DIR__.'/includes/app.php';\nverifyPost();\nheader('Content-Type: application/json');\nif (!$account) {\n    http_response_code(401);\n    exit(json_encode(['message'=>'Sign in to save projects.']));\n}\n$id = filter_var(input('id'), FILTER_VALIDATE_INT);\nif (!$id || !query('SELECT id FROM projects WHERE id=?',[$id])->fetchColumn()) {\n    http_response_code(404);\n    exit(json_encode(['message'=>'This project is no longer available.']));\n}\n$params = [$account['id'], $id];\n$removed = query('DELETE FROM saved_projects WHERE user_id=? AND project_id=?',$params)->rowCount();\nif (!$removed) query('INSERT INTO saved_projects (user_id,project_id) VALUES (?,?)',$params);\n$count = query('SELECT COUNT(*) FROM saved_projects WHERE user_id=?',[$account['id']])->fetchColumn();\necho json_encode(['saved'=>!$removed, 'count'=>$count]);\n",
        "output": "Public Portfolio Frontend (Live DB + Responsive UI):\n• Hero & Scene: Multi-layer Mayon Volcano parallax intro with scroll reveal transitions\n• Identity Pass: Draggable swinging lanyard badge flipping between portrait photo, CSPC/BSIT program card, and SVG QR codes (LinkedIn & Facebook via includes/qr.php)\n• Tech & Sections: Counter-scrolling Languages & Technologies carousels followed by the 7 public section tiles + conditional Admin Dashboard tile\n• Dedicated Pages: About (with Inbox contact form), Services, Experiences, Skills, Projects (Personal reel/grid + ITEC 311 coursework), Certifications & Certificates archive search, and Résumé\n• Visitor Features: Signed-in members can bookmark projects via save.php and view their Saved list under #saved",
        "images": [
          {
            "src": "finals/final-hero.png",
            "label": "Mayon Hero"
          },
          {
            "src": "finals/final-desktop.png",
            "label": "Identity Pass"
          },
          {
            "src": "finals/final-modules.png",
            "label": "Stack & Tiles"
          },
          {
            "src": "finals/final-projects.png",
            "label": "Projects"
          },
          {
            "src": "finals/final-services-public.png",
            "label": "Services"
          },
          {
            "src": "finals/final-mobile.png",
            "label": "Mobile UI"
          }
        ],
        "note": "Switch tabs on the right to inspect the live Mayon hero, interactive ID badge, tech carousels, subpages, and mobile viewport."
      },
      {
        "number": 2,
        "label": "Authentication, 6-digit email OTP & Google OAuth",
        "problem": "Build user authentication and role-based session control with password_hash()/password_verify(), prepared statements across portfolio_db, 6-digit email OTP verification on new account creation, Google OAuth 2.0 + PKCE instant verification, and Gmail-backed password reset codes.",
        "source": "/* ── includes/app.php (Session Hardening, CSRF Guard & Prepared Statement Helper) ── */\n<?php\ndeclare(strict_types=1);\n\ndate_default_timezone_set('Asia/Manila');\nini_set('session.use_strict_mode', '1');\nini_set('session.use_only_cookies', '1');\nsession_name('mayon_portfolio');\nsession_set_cookie_params([\n    'httponly' => true,\n    'samesite' => 'Lax',\n    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',\n]);\nsession_start();\nheader('X-Content-Type-Options: nosniff');\nheader('X-Frame-Options: DENY');\nheader('Referrer-Policy: strict-origin-when-cross-origin');\nheader('Cache-Control: no-store');\n$catalog = require __DIR__.'/catalog.php';\n\nfunction e(string $value): string {\n    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');\n}\n\nfunction input(string $key, ?array $source = null): string {\n    $value = ($source ?? $_POST)[$key] ?? '';\n    return is_string($value) ? trim($value) : '';\n}\n\nfunction redirect(string $url): never {\n    header('Location: '.$url, true, 303);\n    exit;\n}\n\nfunction notice(string $message, bool $error = false): void {\n    $_SESSION['flash'] = [$message, $error];\n}\n\nfunction flash(): void {\n    if (!isset($_SESSION['flash'])) return;\n    [$message, $error] = $_SESSION['flash'];\n    unset($_SESSION['flash']);\n    echo '<div role=\"status\" class=\"flash '.($error ? 'bad' : 'good').'\">'.e($message).'</div>';\n}\n\nfunction token(): string {\n    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));\n    return '<input type=\"hidden\" name=\"csrf\" value=\"'.e($_SESSION['csrf']).'\">';\n}\n\nfunction verifyPost(): void {\n    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {\n        http_response_code(405);\n        header('Allow: POST');\n        exit('Please use the form to submit this action.');\n    }\n    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input('csrf'))) {\n        http_response_code(403);\n        exit('This form has expired. Refresh the page and try again.');\n    }\n}\n\nfunction query(string $sql, array $params = []): PDOStatement {\n    global $db;\n    $statement = $db->prepare($sql);\n    $statement->execute($params);\n    return $statement;\n}\n\nfunction requireAdmin(): void {\n    global $account;\n    if (!$account) redirect('login.php');\n    if ($account['role'] !== 'admin') redirect('../index.php#home');\n}\n\n\n/* ── admin/google_callback.php (OAuth 2.0 PKCE + Instant Verified Account Creation) ── */\n\nif (!googleConfigured()) {\n    notice('Google Sign-In configuration is missing.', true);\n    redirect('login.php');\n}\n\ntry {\n    $tokens = googleHttpJson('https://oauth2.googleapis.com/token', [\n        'code' => $code,\n        'client_id' => appConfig('google_client_id'),\n        'client_secret' => appConfig('google_client_secret'),\n        'redirect_uri' => $oauth['redirect'],\n        'grant_type' => 'authorization_code',\n        'code_verifier' => $oauth['verifier'],\n    ]);\n\n    $accessToken = is_string($tokens['access_token'] ?? null) ? $tokens['access_token'] : '';\n    if ($accessToken === '') throw new RuntimeException('Missing access token from Google.');\n\n    $profile = googleHttpJson('https://openidconnect.googleapis.com/v1/userinfo', null, $accessToken);\n    $sub = is_string($profile['sub'] ?? null) ? trim($profile['sub']) : '';\n    $email = is_string($profile['email'] ?? null) ? mb_strtolower(trim($profile['email'])) : '';\n    $emailVerified = ($profile['email_verified'] ?? false) === true;\n    $displayName = is_string($profile['name'] ?? null) ? trim(preg_replace('/[[:cntrl:]]/u', '', $profile['name'])) : '';\n\n    if ($sub === '' || !$emailVerified || !filter_var($email, FILTER_VALIDATE_EMAIL)) {\n        throw new DomainException('A verified Google email address is required.');\n    }\n    $displayName = mb_substr($displayName !== '' ? $displayName : explode('@', $email)[0], 0, 80);\n\n    $user = query('SELECT id, username, role, auth_version FROM users WHERE google_sub=?', [$sub])->fetch();\n    if (!$user) {\n        $byEmail = query('SELECT id, username, google_sub, role, auth_version, display_name, email_verified_at FROM users WHERE email=?', [$email])->fetch();\n        if ($byEmail) {\n            if ($byEmail['google_sub'] !== null && $byEmail['google_sub'] !== $sub) {\n                throw new DomainException('That email is already linked to a different Google account.');\n            }\n            query(\n                'UPDATE users SET google_sub=?, email_verified_at=COALESCE(email_verified_at, NOW()), display_name=COALESCE(display_name, ?) WHERE id=?',\n                [$sub, $displayName, $byEmail['id']]\n            );\n            $user = $byEmail;\n        }\n    }\n\n    if ($user) {\n        signInUser((int)$user['id'], (int)$user['auth_version'], $user['role']);\n\n/* ── includes/auth.php (6-Digit OTP Issuance, Rate Limit & Verification) ── */\n    )->fetchColumn();\n    return $seconds === false ? 0 : (int)$seconds;\n}\n\nfunction issueAuthCode(string $purpose, string $email, ?int $userId = null, ?array $payload = null): string {\n    $email = mb_strtolower(trim($email));\n    $wait = otpCooldownRemaining($purpose, $email);\n    if ($wait > 0) {\n        throw new DomainException(\"Please wait $wait seconds before requesting another 6-digit code.\");\n    }\n    $code = generateSixDigitCode();\n    $hash = hash('sha256', $code);\n    query('UPDATE auth_codes SET consumed_at=NOW() WHERE purpose=? AND target_email=? AND consumed_at IS NULL', [$purpose, $email]);\n    query(\n        'INSERT INTO auth_codes (purpose, target_email, user_id, code_hash, payload_json, expires_at) VALUES (?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE))',\n        [$purpose, $email, $userId, $hash, $payload !== null ? json_encode($payload, JSON_THROW_ON_ERROR) : null, OTP_TTL_MINUTES]\n    );\n    return $code;\n}\n\nfunction consumeLatestPendingCode(string $purpose, string $email): void {\n    query(\n        'UPDATE auth_codes SET consumed_at=NOW() WHERE purpose=? AND target_email=? AND consumed_at IS NULL',\n        [$purpose, mb_strtolower(trim($email))]\n    );\n}\n\nfunction verifyAuthCode(string $purpose, string $email, string $submittedCode): ?array {\n    $email = mb_strtolower(trim($email));\n    $cleanCode = preg_replace('/\\s+/', '', $submittedCode);\n    if (!preg_match('/^\\d{6}$/', $cleanCode)) return null;\n\n    $row = query(\n        'SELECT * FROM auth_codes WHERE purpose=? AND target_email=? AND consumed_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1',\n        [$purpose, $email]\n    )->fetch();\n    if (!$row) return null;\n\n    if (!hash_equals($row['code_hash'], hash('sha256', $cleanCode))) {\n        $nextAttempts = (int)$row['attempts'] + 1;\n        if ($nextAttempts >= OTP_MAX_ATTEMPTS) {\n            query('UPDATE auth_codes SET attempts=?, consumed_at=NOW() WHERE id=?', [$nextAttempts, $row['id']]);\n        } else {\n            query('UPDATE auth_codes SET attempts=? WHERE id=?', [$nextAttempts, $row['id']]);\n        }\n        return null;\n    }\n\n    $consumed = query(\n        'UPDATE auth_codes SET consumed_at=NOW() WHERE id=? AND consumed_at IS NULL',\n        [$row['id']]\n    )->rowCount();",
        "output": "Security, Auth & Account Controls:\n• Session Hardening: Strict cookie mode, HttpOnly + SameSite=Lax session (\"mayon_portfolio\"), session_regenerate_id(true) on login, and auth_version session invalidation\n• New Account Verification: Sign-up validates inputs and emails a 15-minute SHA-256 hashed 6-digit OTP via TLS SMTP before activating the user account (subsequent sign-ins require no repeat 2FA)\n• Google OAuth 2.0 + PKCE: \"Continue with Google\" verifies Google email_verified identity and signs in/provisions normal accounts right away\n• Recovery & Account Settings: Forgot password dispatches 6-digit recovery codes by email (plus 32-char offline backup code fallback); account.php lets members edit email/profile or set a local password",
        "images": [
          {
            "src": "finals/final-login.png",
            "label": "Sign in & Google"
          },
          {
            "src": "finals/final-register.png",
            "label": "Email OTP Sign-up"
          },
          {
            "src": "finals/final-reset.png",
            "label": "Forgot Password"
          },
          {
            "src": "finals/final-account.png",
            "label": "My Account"
          }
        ],
        "note": "Includes CSRF verification on every POST handler and out-of-repo credential loading outside the ZIP."
      },
      {
        "number": 3,
        "label": "Administration dashboard & CRUD handlers",
        "problem": "Create the secure Admin Dashboard hub and full Create, Read, Update, Delete (CRUD) modules for Personal Info, Projects (Personal + ITEC 311 coursework), Services (including image upload), Experience, Skills, Certifications, Certificates, Résumé, and Contact Inbox.",
        "source": "/* ── admin/dashboard.php (Hub Overview & Live Record Counts) ── */\n<?php\ndeclare(strict_types=1);\nrequire __DIR__.'/layout.php';\nrequire_once dirname(__DIR__).'/includes/gallery.php';\nstartPage('Dashboard','dashboard');\n$images = galleryPreviews();\n$covers = [\n    'personal_info'=>'assets/about-portrait.png',\n    'services'=>$images['services'][0] ?? 'assets/service-design.svg',\n    'experience'=>'assets/experience-talk.png',\n    'skills'=>'assets/skill-code.svg',\n    'projects'=>$images['projects'][0] ?? null,\n    'certifications'=>$images['credentials'][0] ?? null,\n    'certificates'=>$images['certificates'][0] ?? null,\n    'resume'=>$images['resume'][0] ?? null,\n];\n$unread = (int)query('SELECT COUNT(*) FROM messages WHERE seen=0')->fetchColumn();\n?>\n<div class=\"intro-row\">\n    <p>Changes you save appear on the public portfolio.</p>\n    <a class=\"btn\" href=\"messages.php\">Inbox · <?= $unread ?> unread</a>\n</div>\n<div class=\"cards\">\n    <?php foreach ($catalog as $key=>$section):\n        $count = query(\"SELECT COUNT(*) FROM `$key`\")->fetchColumn();\n        $extraCount = $key === 'projects' ? (int)query('SELECT COUNT(*) FROM itec311_entries')->fetchColumn() : 0; ?>\n        <a class=\"card\" href=\"<?= adminLink($key) ?>\">\n            <span class=\"pic pic-<?= e($key) ?>\" aria-hidden=\"true\">\n                <?php if ($covers[$key]): ?>\n                    <img src=\"<?= e(assetHref($covers[$key])) ?>\" alt=\"\">\n                <?php else: ?>\n                    <?= mark() ?>\n                <?php endif ?>\n            </span>\n            <span class=\"description\">\n                <strong><?= $key==='personal_info'?'Personal info':e($section['label']) ?></strong>\n                <span><?= e($section['hint']) ?></span>\n                <b><?= isset($section['single'])?'Edit':'Manage '.($extraCount ? \"$count + $extraCount ITEC 311\" : $count) ?> →</b>\n\n/* ── admin/process.php (Validation, Uploads & Parameterized SQL Writes) ── */\n\nfunction validateField(string $value, array $spec): ?string {\n    [$label,$type,$limit] = $spec;\n    if ($value==='' && str_ends_with($type,'?')) return null;\n    $type = rtrim($type,'?');\n    if ($value==='') throw new DomainException(\"Please enter $label.\");\n    if (is_int($limit) && mb_strlen($value)>$limit) throw new DomainException(\"$label is too long.\");\n    $valid = match($type) {\n        'number' => filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>100]])!==false,\n        'year' => ctype_digit($value) && $value>=1900 && $value<=2100,\n        'date' => (DateTimeImmutable::createFromFormat('!Y-m-d',$value) ?: null)?->format('Y-m-d')===$value && (int)substr($value,0,4)>=1000,\n        'email' => filter_var($value,FILTER_VALIDATE_EMAIL)!==false,\n        'url' => filter_var($value,FILTER_VALIDATE_URL) && preg_match('~^https?://~i',$value),\n        'image','icon','document' => validAsset($value,$type),\n        'choice' => in_array($value,$limit,true),\n        default => true,\n    };\n    if (!$valid) throw new DomainException(\"Check the value for $label.\");\n    return $value;\n}\n\n// Identifiers come only from the fixed catalog. All submitted values are bound.\n$key = input('section');\n$action = input('action');\n$id = filter_var(input('id'),FILTER_VALIDATE_INT);\nif (!isset($catalog[$key]) || !in_array($action,['create','update','delete'],true) ||\n    $id===false || $id<0 || ($action==='create')!==($id===0)) {\n    http_response_code(400);\n    exit('Invalid request.');\n}\n$section = $catalog[$key];\n$single = isset($section['single']);\nif ($single && ($action!=='update' || $id!==1)) {\n    http_response_code(403);\n    exit('This section only supports editing.');\n\n/* ── admin/manage_itec311.php (Coursework Entries, Problems & Multi-Screenshot CRUD) ── */\n            $slug = strtolower(input('slug'));\n            $posted = input('posted');\n            $due = input('due');\n            $kind = input('kind');\n            $itemKind = input('item_kind') ?: 'Problem';\n            $itemUnit = input('item_unit') ?: 'problems';\n            $sortRaw = input('sort_order');\n            $cssCode = is_string($_POST['css_code'] ?? null) ? trim($_POST['css_code']) : '';\n\n            if (!in_array($term, ['Finals', 'Midterms'], true)) throw new DomainException('Choose Finals or Midterms.');\n            if ($title === '' || mb_strlen($title) > 160) throw new DomainException('Enter a title (up to 160 characters).');\n            if ($slug === '') {\n                $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-');\n            }\n            if (!preg_match('/^[a-z0-9-]{2,80}$/', $slug)) {\n                throw new DomainException('Slug may contain only lowercase letters, numbers, and hyphens (2–80 characters).');\n            }\n            if ($posted === '' || mb_strlen($posted) > 40) throw new DomainException('Enter a posted date label (e.g. Dec 14).');\n            if (mb_strlen($due) > 80) throw new DomainException('Due label must be 80 characters or fewer.');\n            if ($kind === '' || mb_strlen($kind) > 40) throw new DomainException('Enter an entry kind (e.g. Activity).');\n            if (mb_strlen($itemKind) > 24 || mb_strlen($itemUnit) > 24) throw new DomainException('Item labels are too long.');\n            $sortOrder = ($sortRaw !== '' && filter_var($sortRaw, FILTER_VALIDATE_INT) !== false)\n                ? (int)$sortRaw\n                : ((int)query('SELECT COALESCE(MAX(sort_order),0) + 10 FROM itec311_entries WHERE term=?', [$term])->fetchColumn());\n\n            $upload = uploadedAsset('pdf', 'document', 'Brief PDF');\n            if ($upload) {\n                [$tmp, $rel] = $upload;\n                $dest = dirname(__DIR__).'/'.$rel;\n                if (!is_dir(dirname($dest))) @mkdir(dirname($dest), 0755, true);\n                if (!move_uploaded_file($tmp, $dest)) throw new DomainException('Unable to save uploaded PDF.');\n                $written[] = $dest;\n                $pdfVal = $rel;\n            } else {\n                $pdfVal = normalizeAssetInput(input('pdf'), 'document', 'Brief PDF');\n            }\n\n            if ($id > 0) {",
        "output": "Admin Hub & Section Management:\n• Dashboard Overview: Live counts for all 8 sections plus Inbox unread badge and My account link\n• Full CRUD + Uploads: Drag-and-drop image/PDF uploader (JPG, PNG, WebP, GIF, PDF validated via finfo & getimagesize), edit pre-fill, validation rollback, and Open current links\n• Complete Project Control: Manage both Personal projects and ITEC 311 activities, modules, source code, outputs, brief PDFs, and multi-screenshot tabs\n• Themed Confirmation Dialog: Native <dialog> modal with backdrop blur matching the dark-navy & gold studio theme on all delete actions",
        "images": [
          {
            "src": "finals/final-dashboard.png",
            "label": "Dashboard Hub"
          },
          {
            "src": "finals/final-service-add.png",
            "label": "Service Upload"
          },
          {
            "src": "finals/final-itec-admin.png",
            "label": "ITEC 311 CRUD"
          },
          {
            "src": "finals/final-confirm.png",
            "label": "Confirm Dialog"
          }
        ],
        "note": "All dashboard views captured directly against the live PHP 8.2 + MariaDB runtime."
      },
      {
        "number": 4,
        "label": "Live DB integration & submission package",
        "problem": "Ensure every Admin change updates the public portfolio immediately across desktop and mobile viewports, bundle offline HTML previews cleanly, and ship FinalProject_BSIT-3A&Eloreta.zip with fresh database SQL and README.",
        "source": "/* ── projects.php (Live MariaDB Queries for Personal & ITEC 311 Collections) ── */\n<?php\ndeclare(strict_types=1);\nrequire __DIR__.'/includes/public.php';\nrequire_once __DIR__.'/includes/itec311.php';\n$projects = rows('projects');\n$itecPayload = itec311CoursePayload();\n$saved = $account ? query('SELECT project_id FROM saved_projects WHERE user_id=?', [$account['id']])->fetchAll(PDO::FETCH_COLUMN) : [];\npublicHeader('projects');\n?>\n<section id=\"projects\" aria-label=\"Projects\" tabindex=\"-1\">\n    <div class=\"row\">\n        <div class=\"filters\">\n            <button class=\"filter selected\" data-filter=\"all\" aria-pressed=\"true\">All projects</button>\n            <?php if ($account): ?>\n                <button class=\"filter\" data-filter=\"saved\" aria-pressed=\"false\">Saved (<span id=\"saved-count\"><?= count($saved) ?></span>)</button>\n\n/* ── admin/logout.php (Clean Session & Cookie Termination) ── */\n<?php\ndeclare(strict_types=1);\nrequire dirname(__DIR__).'/includes/app.php';\nverifyPost();\n$_SESSION = [];\nsetcookie(session_name(), '', time()-3600, '/', '', session_get_cookie_params()['secure'], true);\nsession_destroy();\nredirect('login.php');\n",
        "output": "End-to-End Integration & Packaging Verified:\n• Immediate Persistence: Admin edits across Personal Info, Services, Experience, Skills, Projects, ITEC 311, Certifications, Certificates, and Résumé reflect immediately on all public routes\n• Responsive Layouts: Verified across desktop (1440x900) and mobile (390x844) with zero horizontal overflow or console errors\n• Portable Bundle: FinalProject_BSIT-3A&Eloreta.zip packages portfolio/, portfolio_db.sql, launch.php, Start Portfolio.cmd, and README.txt with SHA-256 verified integrity",
        "images": [
          {
            "src": "finals/final-desktop.png",
            "label": "Frontend Desktop"
          },
          {
            "src": "finals/final-dashboard.png",
            "label": "Admin Dashboard"
          },
          {
            "src": "finals/final-mobile.png",
            "label": "Mobile View"
          }
        ],
        "note": "Updated screenshots reflect the latest full-stack build across both public visitor routes and the admin dashboard."
      }
    ]
  }
];
