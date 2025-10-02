{{-- resources/views/home.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Portfolio | Dimas</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Boxicons + FontAwesome --}}
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    {{-- Custom CSS --}}
    <!-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> -->
</head>

<body id="home" class="bg-black text-white">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2" href="#"><span class="text-danger">D</span>imas <span class="text-danger">H</span>.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto ">
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="pt-5 mt-5 text-center pb-5">
        <div class="container">
            <img src="{{ asset('images/profil.jpg') }}" class="rounded-circle border border-4 border-warning mb-3" width="200" height="200" alt="profil">
            <p><em>Hello, I'm</em></p>
            <h2 class="fw-bold">Dimas Hidayatulloh</h2>
            <h4 class="pb-5">Student | <span class="text-danger">Web Developer</span></h4>

            <div class="d-flex justify-content-center gap-4 mt-3">
                <a href="https://facebook.com/dimzfrando" target="_blank"
                    class="d-flex align-items-center justify-content-center rounded-circle bg-dark text-white text-decoration-none"
                    style="width:60px;height:60px;font-size:28px;color:#4267b2;">
                    <i class="fab fa-facebook-f"></i>
                </a>

                <a href="https://twitter.com/dimas_frando" target="_blank"
                    class="d-flex align-items-center justify-content-center rounded-circle bg-dark text-white text-decoration-none"
                    style="width:60px;height:60px;font-size:28px;color:#1da1f2;">
                    <i class="fab fa-twitter"></i>
                </a>

                <a href="https://www.instagram.com/dimas.frando/" target="_blank"
                    class="d-flex align-items-center justify-content-center rounded-circle bg-dark text-white text-decoration-none"
                    style="width:60px;height:60px;font-size:28px;color:#e1306c;">
                    <i class="fab fa-instagram"></i>
                </a>

                <a href="https://github.com/dimashidayatulloh" target="_blank"
                    class="d-flex align-items-center justify-content-center rounded-circle bg-dark text-white text-decoration-none"
                    style="width:60px;height:60px;font-size:28px;color:#fff;">
                    <i class="fab fa-github"></i>
                </a>

                <a href="https://www.youtube.com/@dimasfrando6105" target="_blank"
                    class="d-flex align-items-center justify-content-center rounded-circle bg-dark text-white text-decoration-none"
                    style="width:60px;height:60px;font-size:28px;color:#ff0000;">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>

        </div>
    </section>

    {{-- About --}}
    <section id="about" class="py-5 text-center pb-5">
        <div class="container">
            <h2>About Me</h2>
            <p>
                I'm currently study computer science at Pasundan University.<br />
                I am an enthusiastic, self-motivated, reliable, responsible <br />
                and hard working person.
            </p>
        </div>
    </section>

    {{-- Skills --}}
    <section id="skills" class="py-5 text-center">
        <div class="container">
            <h2>Skills</h2>
            <div class="row justify-content-center mt-4">
                @php
                $skills = [
                ['HTML5','https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['CSS3','https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['JavaScript','https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg'],
                ['TypeScript','https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg'],
                ['React','https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg'],
                ['Node.js','https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg'],
                ];
                @endphp
                @foreach($skills as [$name, $icon])
                <div class="col-4 col-md-2 mb-4">
                    <img src="{{ $icon }}" alt="{{ $name }}" width="60" height="60">
                    <p>{{ $name }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Projects --}}
    <section id="projects" class="py-5 text-center">
        <div class="container">
            <h2>Projects</h2>
            <div class="row mt-4">
                <div class="col-md-4 mb-3" data-aos="zoom-in-right">
                    <div class="card h-100">
                        <img src="{{ asset('images/bootstrap-portfolio.png') }}" class="card-img-top">
                        <div class="card-body">
                            <h3 class="card-title">Bootstrap Portfolio</h3>
                            <p class="card-text">Some quick example text to build on the card title.</p>
                            <button class="btn btn-warning w-100">Show Detail</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3" data-aos="zoom-in">
                    <div class="card h-100">
                        <img src="{{ asset('images/gallery.png') }}" class="card-img-top">
                        <div class="card-body">
                            <h3 class="card-title">Gallery</h3>
                            <p class="card-text">Some quick example text to build on the card title.</p>
                            <button class="btn btn-warning w-100">Show Detail</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3" data-aos="zoom-in-left">
                    <div class="card h-100">
                        <img src="{{ asset('images/pixel-game.png') }}" class="card-img-top">
                        <div class="card-body">
                            <h3 class="card-title">2D Games</h3>
                            <p class="card-text">Some quick example text to build on the card title.</p>
                            <button class="btn btn-warning w-100">Show Detail</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Contact</h2>
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control bg-black text-white p-2" placeholder="Your name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control bg-black text-white p-2" placeholder="Your email" required>
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <textarea id="subject" name="message" class="form-control bg-black text-white p-2" rows="5" placeholder="Write something" required></textarea>
                </div>
                <button type="submit" class="btn btn-warning w-100">Send</button>
            </form>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="text-center py-3 text-white">
        <p class="mb-0">&copy; 2022 | Designed By Dimas Hidayatulloh</p>
    </footer>

    {{-- Bootstrap + AOS + Custom JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</body>

</html>