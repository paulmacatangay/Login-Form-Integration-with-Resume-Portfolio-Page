<?php
session_start();

$username = "admin";
$password = "1234";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input_username = trim($_POST['username']);
    $input_password = trim($_POST['password']);

    if ($input_username === "" || $input_password === "") {
        $error = "All fields are required!";
    } elseif ($input_username === $username && $input_password === $password) {
        $_SESSION['loggedin'] = true;
    } else {
        $error = "Invalid username or password.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: resume.php");
    exit;
}
?>

<?php if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true): ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f7f8fb;
  margin: 0;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

form {
  background: #fff;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  width: 320px;
  display: flex;
  flex-direction: column;
  text-align: center;
}

h2 {
  margin-top: 0;
  margin-bottom: 16px;
  font-weight: bold;
}

input {
  display: block;
  width: 90%;
  margin: 8px auto;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  box-sizing: border-box;
}

button {
  width: 90%;
  margin: 8px auto;
  padding: 12px;
  background: #007BFF;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 16px;
}

button:hover {
  background: #0056b3;
}

.error {
  color: red;
  font-size: 14px;
  margin-top: 10px;
}
</style>
</head>
<body>
<form method="POST" action="">
  <h2>Login</h2>
  <input type="text" name="username" placeholder="Username">
  <input type="password" name="password" placeholder="Password">
  <button type="submit">Login</button>
  <?php if ($error): ?>
    <p class="error"><?php echo $error; ?></p>
  <?php endif; ?>
</form>
</body>
</html>

<?php else: ?>

<?php
$data = [
    'name' => 'Paul Andrew Macatangay',
    'title' => 'Computer Science Student',
    'photo' => 'paul-photo.jpg',
    'contact' => [
        'email' => 'paulandrewcmacatangay@gmail.com',
        'phone' => '+63 991 241 8619',
        'location' => 'Lobo, Batangas',
        'github' => 'https://github.com/paulmacatangay'
    ],
    'summary' => "Aspiring software engineer passionate about technology, programming, and continuous learning. Dedicated to developing efficient and user-friendly solutions.",
    'skills' => ['PHP', 'HTML/CSS', 'JavaScript', 'MySQL', 'Laravel', 'Git'],
    'personal_info' => [
        'Date of Birth' => 'June 2, 2005',
        'Place of Birth' => 'Batangas City',
        'Civil Status' => 'Single',
        'Field of Specialization' => 'Computer Science'
    ],
    'education' => [
        ['degree' => 'Elementary','school' => 'Lobo Central School','dates' => '2017'],
        ['degree' => 'Secondary','school' => 'Lord Immanuel Institute Foundation, Inc.','dates' => '2023'],
        ['degree' => 'Tertiary','school' => 'Batangas State University','dates' => 'Present']
    ],
    'languages' => ['Filipino – Native', 'English – Proficient'],
    'projects' => [
        [
            'name' => 'bookXpress: Book Rental System',
            'link' => 'https://github.com/paulmacatangay/bookXpress',
            'tech' => ['Java', 'MySQL']
        ],
        [
            'name' => "Johnson's Algorithm with Pairing Heap",
            'link' => 'https://github.com/paulmacatangay/DAA-Source-Code',
            'tech' => ['Python']
        ],
        [
            'name' => 'EcoMap',
            'link' => 'https://github.com/Andaljc1218/ECO-MAP',
            'tech' => ['HTML', 'CSS', 'MySQL']
        ]
    ]
];
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($data['name']); ?> — Resume</title>
  <style>
    :root{--accent:#0b76ef;--muted:#666}
    body{font-family:Inter,Segoe UI,Roboto,Arial,sans-serif;margin:0;background:#f7f8fb;color:#222}
    .container{max-width:900px;margin:32px auto;background:#fff;box-shadow:0 6px 18px rgba(20,20,40,.06);border-radius:10px;overflow:hidden}
    header{display:flex;gap:24px;padding:28px;align-items:center}
    .avatar img{width:96px;height:96px;border-radius:8px;object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.1)}
    .hgroup h1{margin:0;font-size:22px}
    .hgroup p{margin:6px 0 0;color:var(--muted)}
    .contact-icons{margin-top:8px;font-size:14px;color:var(--muted)}
    .contact-icons span{display:inline-flex;align-items:center;margin-right:16px}
    .contact-icons img{width:14px;height:14px;margin-right:6px;opacity:0.8}
    .main{display:grid;grid-template-columns:1fr 320px;gap:24px;padding:0 28px 28px}
    .section{padding:18px 0;border-top:1px solid #f0f2f5}
    h2{margin:0 0 12px;font-size:16px;color:var(--accent)}
    ul{margin:0;padding:0;list-style:none}
    li{margin-bottom:12px}
    .meta{color:var(--muted);font-size:13px}
    .badge{display:inline-block;padding:6px 8px;border-radius:6px;background:#f1f7ff;margin:4px 6px 0 0;font-size:13px}
    .right{background:#fbfdff;padding:18px;border-left:1px solid #f0f2f5}
    .project-link{font-size:12px;display:inline-flex;align-items:center;color:var(--accent);margin-top:4px}
    .project-link img{width:14px;height:14px;margin-left:4px;vertical-align:middle}
    a{color:var(--accent);text-decoration:none}
    .logout-btn {font-size:14px;color:red;text-decoration:none;}
    @media(max-width:800px){.main{grid-template-columns:1fr;}.right{border-left:none;border-top:1px solid #f0f2f5}}
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="avatar">
        <img src="<?php echo htmlspecialchars($data['photo']); ?>" alt="Profile Photo">
      </div>
      <div class="hgroup">
        <h1><?php echo htmlspecialchars($data['name']); ?></h1>
        <p><?php echo htmlspecialchars($data['title']); ?> · <span class="meta"><?php echo htmlspecialchars($data['contact']['location']); ?></span></p>
        <p><a href="?logout=true" class="logout-btn">Logout</a></p>

        <div class="contact-icons">
          <span><img src="https://img.icons8.com/ios-filled/50/000000/gmail.png" alt="Gmail"><?php echo htmlspecialchars($data['contact']['email']); ?></span>
          <span><img src="https://img.icons8.com/ios-filled/50/000000/phone.png" alt="Phone"><?php echo htmlspecialchars($data['contact']['phone']); ?></span>
          <span><img src="https://img.icons8.com/ios-filled/50/000000/github.png" alt="GitHub"><a href="<?php echo htmlspecialchars($data['contact']['github']); ?>" target="_blank">paulmacatangay</a></span>
        </div>
      </div>
    </header>

    <div class="main">
      <main>
        <section class="section">
          <h2>Personal Information</h2>
          <ul>
            <?php foreach($data['personal_info'] as $key => $value): ?>
              <li><strong><?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?></li>
            <?php endforeach; ?>
          </ul>
        </section>

        <section class="section">
          <h2>Summary</h2>
          <p><?php echo htmlspecialchars($data['summary']); ?></p>
        </section>

        <section class="section">
          <h2>Education</h2>
          <ul>
            <?php foreach($data['education'] as $ed): ?>
              <li>
                <strong><?php echo htmlspecialchars($ed['degree']); ?></strong>
                <div class="meta"><?php echo htmlspecialchars($ed['school']); ?> · <?php echo htmlspecialchars($ed['dates']); ?></div>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>

        <section class="section">
          <h2>Languages</h2>
          <div>
            <?php foreach($data['languages'] as $lang): ?>
              <span class="badge"><?php echo htmlspecialchars($lang); ?></span>
            <?php endforeach; ?>
          </div>
        </section>
      </main>

      <aside class="right">
        <section class="section">
          <h2>Skills</h2>
          <div>
            <?php foreach($data['skills'] as $s): ?>
              <span class="badge"><?php echo htmlspecialchars($s); ?></span>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="section">
          <h2>Projects</h2>
          <ul>
            <?php foreach($data['projects'] as $p): ?>
              <li>
                <strong><?php echo htmlspecialchars($p['name']); ?></strong>
                <?php foreach($p['tech'] as $tech): ?>
                  <span class="badge"><?php echo htmlspecialchars($tech); ?></span>
                <?php endforeach; ?>
                <a class="project-link" href="<?php echo htmlspecialchars($p['link']); ?>" target="_blank">
                  View on <img src="https://img.icons8.com/ios-filled/50/000000/github.png" alt="GitHub">
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      </aside>
    </div>
  </div>
</body>
</html>

<?php endif; ?>
