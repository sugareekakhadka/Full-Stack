
<?php
require_once 'functions.php';

$courses = [
    [
        "title" => "Computer Networking",
        "description" => "Learn how devices connect, communicate, and share data across local networks and the internet.",
        "image" => "media/computer-networking.jpg",
        "alt" => "Networking",
        "category" => [
            "Level" => "Beginner",
            "Duration" => 5
        ],
        "link" => "#network-notes"
    ],

    [
        "title" => "Full Stack Development",
        "description" => "Learn end-to-end creation of software applications, covering both front end and back end.",
        "image" => "media/full-stack.jpeg",
        "alt" => "Web development",
        "category" => [
            "Level" => "Intermediate",
            "Duration" => 8
        ],
        "link" => "#web-notes"
    ],

    [
        "title" => "Cyber Security and Architecture",
        "description" => "Learn how security controls and policies protect organisations from cyber threats.",
        "image" => "media/cyber-security.jpeg",
        "alt" => "Cyber security",
        "category" => [
            "Level" => "Beginner",
            "Duration" => 5
        ],
        "link" => "#cyber-notes"
    ]
];



$beginnerCourses = getCoursesByLevel($courses, "Beginner");

$courseSummaries = getCourseSummaries($courses);

$totalWeeks = getTotalWeeks($courses);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn It Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <nav>
            <h2 class="logo">Learn It</h2>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#materials">Study Materials</a></li>
                <li><a href="#media">Media</a></li>
            </ul>
        </nav>
    </header>

    <main id="home">
        <div class="content">

            <section class="welcome">
                <div>
                    <h1>Learn something new every day.</h1>
                    <p>Find notes, useful resources and learning videos in one simple place.</p>
                    <a href="#courses" class="button">Explore courses</a>
                </div>
                <img src="media/study.jpg" alt="Books and notebook on a study desk">
            </section>

            <section class="section" id="courses">
                <h2>Popular subjects</h2>
                <div class="course-list">

                    <?php
                    foreach ($courses as $course) {

                        echo '<article class="course-card">';

                        echo '<img src="' . $course["image"] . '" alt="' . $course["alt"] . '">';

                        echo '<h3>' . $course["title"] . '</h3>';

                        echo '<p>' . $course["description"] . '</p>';

                        echo '<p>' . $course["category"]["Level"] . '</p>';

                        echo '<p>' . formatDuration($course["category"]["Duration"]) . '</p>';

                        echo '<a href="' . $course["link"] . '">View study notes</a>';

                        echo '</article>';
                    }
                    ?>

                </div>
            </section>


            <section class="section">

                <h2>Beginner Courses</h2>

                <div class="course-list">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img src="<?php echo $course["image"]; ?>"
                                 alt="<?php echo $course["alt"]; ?>">

                            <h3><?php echo $course["title"]; ?></h3>

                            <p><?php echo $course["description"]; ?></p>

                            <p>Level: <?php echo $course["category"]["Level"]; ?></p>

                            <p>Duration: <?php echo formatDuration($course["category"]["Duration"]); ?></p>

                            <a href="<?php echo $course["link"]; ?>">
                                View study notes
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <section class="section">

                <?php
                echo '<h2>Course at a glance</h2>';

                echo '<ul>';

                foreach ($courseSummaries as $summary) {
                    echo '<li>' . $summary . '</li>';
                }

                echo '</ul>';
                ?>

            </section>


            <section class="section">

                <h2>Total Study Time</h2>

                <p>Total study time: <?php echo $totalWeeks; ?> weeks</p>

            </section>


            <section class="section" id="materials">
                <h2>Study materials</h2>
                <div class="material-box">
                    <h3>Choose a topic</h3>
                    <p>Click on a study material to learn more.</p>
                    <ul class="material-links">
                        <li><a href="https://www.netacad.com/courses/networking-basics" target="_blank">Introduction to Computer Networking Basics</a></li>
                        <li><a href="https://developer.mozilla.org/en-US/docs/Learn_web_development" target="_blank">Web Development</a></li>
                        <li><a href="https://www.nist.gov/cybersecurity" target="_blank">NIST Cybersecurity Resources</a></li>
                    </ul>
                </div>
            </section>


            <section class="section" id="notes">
                <h2>Read your notes</h2>

                <article class="note-card" id="network-notes">
                    <h3>Introduction to Computer Networking</h3>
                    <p>Computer networking refers to the connection of two or more computing devices in order to exchange data and use shared resources via wired or wireless connections. Computer networks are based on established standards of communication known as protocols like TCP/IP.</p>
                </article>

                <article class="note-card" id="web-notes">
                    <h3>Web development notes</h3>
                    <p>Full Stack Development refers to the development of the front end and back end of a website or web application. The front end deals with the user interface and interaction whereas the back end takes care of server side activities and application development. It employs various technologies like HTML, CSS JavaScript, PHP and MySQL for developing the web applications.</p>
                </article>

                <article class="note-card" id="cyber-notes">
                    <h3>Cyber-security and Architecture notes</h3>
                    <p>Cyber Security Architecture refers to the structure of security mechanisms that are put in place to guard networks, computers, applications, and information from cyber attacks. This process entails putting security measures into place like firewalls, encryption, access control and surveillance mechanisms.</p>
                </article>
            </section>


            <section class="section" id="media">
                <h2>Learning corner</h2>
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
                        <p>Learn important tips for staying safe online.</p>
                    </article>

                </div>
            </section>

        </div>


        <aside>
            <h2>Study tips</h2>
            <figure>
                <img src="media/notes.jpg" alt="Student writing notes in a notebook">
                <figcaption>Make time for learning every day.</figcaption>
            </figure>
            <ul>
                <li>Make a daily study plan.</li>
                <li>Keep your notes organised.</li>
                <li>Revise what you learn.</li>
                <li>Practice regularly.</li>
                <li>Document your work.</li>
                <li>Set a goal for each session.</li>
            </ul>
            <h3>Reminder</h3>
            <p>Small steps every day can help you reach your learning goals.</p>
        </aside>

    </main>

    <footer>
        <p>Learn It</p>
        <p>Built for 5CS045 Full Stack Web Development, Week 1.</p>
    </footer>

</body>
</html>
