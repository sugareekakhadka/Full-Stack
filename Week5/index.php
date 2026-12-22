<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$sql = "SELECT
            c.CourseID,
            c.CourseName,
            c.Description,
            c.Image,
            c.DurationWeeks,
            cl.LevelName
        FROM Course c
        INNER JOIN CourseLevel cl
        ON c.LevelID = cl.LevelID
        ORDER BY c.CourseID DESC";

$stmt = $pdo->query($sql);
$courses = $stmt->fetchAll();

$search = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resource r INNER JOIN Course c ON r.CourseID = c.CourseID';

$countStmt = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$countStmt->execute($params);
$totalRecords = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$resourceSql = 'SELECT r.ResourceID, r.Title, r.ResourceType,
    r.ResourceURL, r.ThumbnailFile, c.CourseName'
    . $fromSql . $whereSql
    . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset';

$resourceStmt = $pdo->prepare($resourceSql);
foreach ($params as $key => $value) {
    $resourceStmt->bindValue(':' . $key, $value);
}
$resourceStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$resourceStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$resourceStmt->execute();
$resources = $resourceStmt->fetchAll();

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn It Learning Platform</title> <link rel="stylesheet" href="style.css">
</head>

<body>
<header>
    <nav>
        <h2 class="logo">Learn It</h2>

        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Learning Resources</a></li>
            <li><a href="#materials">Study Materials</a></li>
            <li><a href="#media">Media</a></li>

            <?php if (!empty($_SESSION['user_id'])): ?>

            <li><a href="add.php">Add Resource</a></li>
            <li class="nav-user">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></li>
            <li><a class="logout-btn" href="logout.php">Logout</a></li>
            <?php else: ?>
            <li><a class="login-btn" href="login.php">Login</a></li>
            <li><a class="register-btn" href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main id="home">
    <div class="content">
        <section class="welcome">
            <div>

                <h1>Learn something new every day.</h1>

                <p>Find notes, useful resources and learning videos in one simple place.</p>
                <a href="#courses" class="button"> Explore courses</a>
            </div>
            <img src="media/study.jpg" alt="Books and notebook on a study desk">
        </section>

        <section class="section" id="courses">

            <h2>Popular Subjects</h2>

            <div class="course-list">
                <?php if (empty($courses)): ?>
                    <p>No courses available yet.</p>

                    <?php else: ?>

                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">
                            <?php if (!empty($course["Image"])): ?>
                                <img src="<?php echo htmlspecialchars($course["Image"], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($course["CourseName"], ENT_QUOTES, 'UTF-8'); ?>">

                            <?php endif; ?>

                            <h3><?php echo htmlspecialchars($course["CourseName"]); ?></h3>
                    
                            <p><?php echo htmlspecialchars($course["Description"] ?? ''); ?></p>
                            <p> Level:<?php echo htmlspecialchars($course["LevelName"]); ?></p>
                            <p>Duration:<?php echo formatDuration($course["DurationWeeks"]); ?></p>

                            <a href="#notes">View study notes</a>
                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </section>

        <section class="section">

            <h2>Beginner Courses</h2>

            <div class="course-list">

                <?php if (empty($beginnerCourses)): ?>
                    <p>No beginner courses available.</p>

                <?php else: ?>

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <?php if (!empty($course["Image"])): ?>

                                <img src="<?php echo htmlspecialchars($course["Image"], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($course["CourseName"], ENT_QUOTES, 'UTF-8'); ?>" >

                            <?php endif; ?>

                            <h3><?php echo htmlspecialchars($course["CourseName"]); ?></h3>

                            <p><?php echo htmlspecialchars($course["Description"] ?? ''); ?></p>
                            <p>Level:<?php echo htmlspecialchars($course["LevelName"]); ?></p>
                            <p>Duration:<?php echo formatDuration($course["DurationWeeks"]); ?></p>
                            
                            <a href="#notes"> View study notes</a>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </section>

        <section class="section">

            <h2>Course at a Glance</h2>

            <ul>
                <?php if (empty($courseSummaries)): ?>
                    <li>No courses available.</li>
                <?php else: ?>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li> <?php echo htmlspecialchars($summary); ?></li>

                    <?php endforeach; ?>

                <?php endif; ?>
            </ul>
        </section>

        <section class="section">
            <h2>Total Study Time</h2>
            <p> Total study time:
                <strong><?php echo (int)$totalWeeks; ?> weeks</strong>
            </p>
        </section>

        <section class="section" id="resources">
            <h2>Learning Resources</h2>

            <form class="resource-search" method="GET" action="index.php#resources" class="resource-search">
                <input type="text" name="q" placeholder="Search resources"
                       value="<?php echo htmlspecialchars($search); ?>">
                <select name="course">
                    <option value="">All Courses</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo (int)$course['CourseID']; ?>"
                            <?php if ((int)$course['CourseID'] === $courseId) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($course['CourseName']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="button">Search</button>
                <a class="reset-btn" href="index.php#resources">Reset</a>
            </form>

            <div class="course-list">
                <?php if (empty($resources)): ?>

                    <p>No learning resources found.</p>
                <?php else: ?>

                    <?php foreach ($resources as $row): ?>

                        <article class="course-card">
                            <h3> <?php echo htmlspecialchars($row["Title"]); ?></h3>
                            <p> Type:<?php echo htmlspecialchars($row["ResourceType"] ?? ''); ?></p>
                            <p>Course:<?php echo htmlspecialchars($row["CourseName"]); ?></p>

                            <?php if (!empty($row["ThumbnailFile"])): ?>

                                <img src="uploads/<?php echo rawurlencode(basename($row["ThumbnailFile"])); ?>" alt="<?php echo htmlspecialchars($row["Title"]); ?>">
    
                            <?php endif; ?>
                                <div class="resource-actions">
                                    <?php if (!empty($row["ResourceURL"])): ?>
                                    <p><a class="resource-btn open-btn" href="<?= htmlspecialchars($row["ResourceURL"], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Open Resource</a></p>
                                <?php endif; ?>
                                <?php if (!empty($_SESSION['user_id'])): ?>
                                    <p><a class="resource-btn edit-btn" href="edit.php?id=<?= $row['ResourceID'] ?>">Edit Resource</a></p>
                                    <p><a class="resource-btn delete-btn" href="delete.php?id=<?= $row['ResourceID'] ?>">Delete Resource</a></p>
                                <?php endif; ?>
                                </div>
                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>
            </div>

        <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($courseId && $courseId > 0) {
                        $linkParams['course'] = $courseId;
                    }
                    $pageURL = 'index.php?' . http_build_query($linkParams) . '#resources';
                    ?>
                    <a href="<?php echo htmlspecialchars($pageURL); ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>

        </section>

        <section class="section" id="materials">

            <h2>Study Materials</h2>

            <div class="material-box">

                <h3>Choose a Topic</h3>

                <p> Click on a study material to learn more. </p>

                <ul class="material-links">
                    <li> <a href="https://www.netacad.com/courses/networking-basics" target="_blank" rel="noopener noreferrer"> Introduction to Computer Networking Basics</a></li>
                    <li> <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development" target="_blank" rel="noopener noreferrer"> Web Development </a> </li>
                    <li> <a href="https://www.nist.gov/cybersecurity" target="_blank" rel="noopener noreferrer">NIST Cybersecurity Resources </a> </li>
                </ul>
            </div>
        </section>

        <section class="section" id="notes">

            <h2>Read Your Notes</h2>

            <article class="note-card" id="network-notes">

                <h3>Introduction to Computer Networking</h3>

                <p> Computer networking refers to the connection of two or more computing devices in order to exchange data and use shared resources via wired or wireless connections.

                    Computer networks are based on established standards of communication known as protocol like TCP/IP. </p>
            </article>

            <article class="note-card" id="web-notes">

                <h3>Web Development Notes</h3>

                <p> Full Stack Development refers to the development of the front end and back end of a website or web application.

                    The front end deals with the user interface and interaction whereas the back end takes care of server-side activities and application development.

                    It employs various technologies like HTML, CSS, JavaScript, PHP and MySQL.</p>

            </article>

            <article class="note-card" id="cyber-notes">

                <h3>Cyber-security and Architecture Notes</h3>

                <p> Cyber Security Architecture refers to the structure of security mechanisms that are put in place to guard networks, computers, applications and information from cyber attacks.

                    This process entails putting security measures into place like firewalls, encryption, access control and surveillance mechanisms. </p>
            </article>
        </section>

        <section class="section" id="media">
            <h2>Learning Corner</h2>

            <div class="media-list">
                <article class="media-box">
                    <h3>Phishing Awareness</h3>
                    <video controls width="100%">
                        <source src="media/video.mp4" type="video/mp4">

                        Your browser does not support video.
                    </video>
                    <p>Learn how to identify and prevent phishing attacks.</p>
                </article>

                <article class="media-box">
                    <h3>Online Safety Audio Lesson</h3>
                    <audio controls>
                        <source src="media/online_learning_lesson.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                    <p>
                        Learn important tips for staying safe online.
                    </p>
                </article>

            </div>
        </section>
    </div>

    <aside>
        <h2>Study Tips</h2>

        <figure>
            <img src="media/notes.jpg" alt="Student writing notes in a notebook">
            <figcaption>
                Make time for learning every day.
            </figcaption>
        </figure>

        <ul>
            <li>Make a daily study plan.</li>
            <li>Keep your notes organised.</li>
            <li>Revise what you learn.</li>
            <li>Practice regularly.</li>
            <li>Document your work.</li>
            <li>Set a goal for each session.</li>
        </ul>
    </aside>

</main>
<footer>
    <p>Learn It</p>
</footer>
</body>
</html>
