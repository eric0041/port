<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Eric Isulat | Portfolio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      scroll-behavior: smooth;
      background: #111;
      color: #fff;
    }

    nav {
      background-color: rgba(17,17,17,0.9);
      padding: 15px;
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
      backdrop-filter: blur(5px);
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-right: 20px;
      font-size: 16px;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #ff5252;
    }

    section {
      min-height: 100vh;
      padding: 100px 40px;
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease;
      position: relative;
      z-index: 1;
    }

    section.visible {
      opacity: 1;
      transform: translateY(0);
    }

    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(-45deg, #ff5252, #ff0000, #111, #444);
      background-size: 400% 400%;
      animation: gradientMove 15s ease infinite;
      z-index: -1;
    }

    @keyframes gradientMove {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    #home {
      text-align: center;
      display: flex;
      flex-direction: column; 
      justify-content: center;
      align-items: center;
    }

    #home img {
      width: 300px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      margin-bottom: 20px;
    }

    #home h1 {
      font-size: 64px;
      font-weight: bold;
      animation: fadeInDown 2s ease;
    }

    #home p {
      font-size: 20px;
      max-width: 600px;
      animation: fadeInUp 2s ease;
    }

    @keyframes fadeInDown {
      from {opacity: 0; transform: translateY(-50px);}
      to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(50px);}
      to {opacity: 1; transform: translateY(0);}
    }

    #about .card {
      background: rgba(255,255,255,0.9);
      color: #111;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      max-width: 500px;
      text-align: center;
      animation: zoomIn 1.5s ease;
    }

    @keyframes zoomIn {
      from {transform: scale(0.8); opacity: 0;}
      to {transform: scale(1); opacity: 1;}
    }

    #skills {
      text-align: center;
    }

    .skills-list {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 20px;
    }

    .skill {
      background: rgba(255,255,255,0.9);
      color: #111;
      padding: 15px 25px;
      margin: 10px;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      transition: transform 0.3s ease;
    }

    .skill:hover {
      transform: scale(1.1);
      background: #ff5252;
      color: #fff;
    }

    #social {
      text-align: center;
    }

    .social-links a {
      display: inline-block;
      margin-right: 15px;
      margin-top: 10px;
      color: white;
      background-color: #ff5252;
      padding: 10px 15px;
      border-radius: 5px;
      text-decoration: none;
      transition: transform 0.3s ease, background-color 0.3s ease;
    }

    .social-links a:hover {
      background-color: #ff0000;
      transform: scale(1.1) rotate(3deg);
    }

    footer {
      background: rgba(17,17,17,0.9);
      color: white;
      text-align: center;
      padding: 20px;
      backdrop-filter: blur(5px);
    }
  </style>
</head>
<body>

  <nav>
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#skills">Skills</a>
    <a href="#social">Social</a>
  </nav>

  <section id="home">
    <!-- ✅ Updated image filename -->
  <img src="images/ME.png" alt="Eric Isulat Professional Photo">
    <h1>Eric Isulat</h1>
    <p> Student / Developer</p>
  </section>

  <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Me</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #111;
      color: #fff;
    }

    #about {
      display: flex;
      justify-content: center;   /* centers horizontally */
      align-items: center;       /* centers vertically */
      min-height: 100vh;         /* full screen height */
    }

    .card {
      background: rgba(255,255,255,0.9);
      color: #111;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      max-width: 600px;
      text-align: center;
    }
  </style>
</head>
<body>

<section id="about">
  <div class="card">
    <h1>About Me</h1>
    <p>
      My name is Eric Isulat, and I am a passionate beginner in the world of technology and creativity. 
      I enjoy exploring front-end design tools like Figma and Visual Studio Code, where I practice building 
      simple yet functional interfaces. I am also learning the basics of HTML, CSS, and JavaScript to strengthen 
      my foundation in web development. Beyond coding, I have a growing interest in video editing, which allows 
      me to express creativity in a different way. 
    </p>
    <p>
      As a student and aspiring developer, I am motivated by curiosity and the drive to improve my skills. 
      I believe that every project, no matter how small, is an opportunity to learn and grow. My goal is to 
      continue developing my abilities and eventually create meaningful digital experiences that combine 
      design and functionality.
    </p>
  </div>
</section>

</body>
</html>



  <section id="skills">
    <h1>My Skills</h1>
    <div class="skills-list">
      <div class="skill">HTML & CSS Basics</div>
      <div class="skill">Front-End Design (Figma)</div>
      <div class="skill">Visual Studio Code</div>
      <div class="skill">Basic JavaScript</div>
      <div class="skill">Video Editing (Beginner)</div>
      <div class="skill">Team Collaboration</div>
    </div>
  </section>

  <section id="social">
    <h1>Connect With Me</h1>
    <div class="social-links">
      <a href="https://facebook.com/YourProfile" target="_blank">Facebook</a>
      <a href="mailto:yourgmail@gmail.com" target="_blank">Gmail</a>
    </div>
  </section>

  <footer>
    <p>© 2026 Eric Isulat | Portfolio</p>
  </footer>

  <script>
    console.log("Portfolio loaded successfully!");
    window.addEventListener("scroll", () => {
      document.querySelectorAll("section").forEach(sec => {
        const rect = sec.getBoundingClientRect();
        if(rect.top < window.innerHeight - 100) {
          sec.classList.add("visible");
        }
      });
    });
  </script>

</body>
</html>
