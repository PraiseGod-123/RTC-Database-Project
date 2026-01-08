document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');

    if (hamburger) {
        hamburger.addEventListener('click', function() {
            this.classList.toggle('active');
            menu.classList.toggle('active');
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (menu && menu.classList.contains('active') && !e.target.closest('.menu') && !e.target.closest('.hamburger')) {
            menu.classList.remove('active');
            hamburger.classList.remove('active');
        }
    });

    // Header scroll effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Check if user is logged in and update UI
    checkUserAuthentication();

    // Mentors data - this would typically come from a database
    const mentors = [
        {
            id: 1,
            name: "Sarah Johnson",
            title: "Senior Software Engineer at TechGiant",
            field: "tech",
            avatar: "/api/placeholder/150/150",
            description: "Specialized in full-stack development with a focus on React and Node.js. Passionate about mentoring new developers and promoting best practices.",
            yearsExperience: 8,
            mentees: 12,
            skills: ["JavaScript", "React", "Node.js", "GraphQL", "AWS"],
            about: "I've been in tech for over 8 years, working on projects ranging from small startups to large enterprise applications. My passion is helping new developers navigate the complex tech landscape and build sustainable careers. I believe in a hands-on mentoring approach, focusing on both technical skills and career development.",
            experience: [
                {
                    position: "Senior Software Engineer",
                    company: "TechGiant",
                    time: "2021 - Present",
                    description: "Leading development of core platform services using React, Node.js, and GraphQL."
                },
                {
                    position: "Software Engineer",
                    company: "InnovateTech",
                    time: "2017 - 2021",
                    description: "Developed and maintained multiple client-facing web applications using modern JavaScript frameworks."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        },
        {
            id: 2,
            name: "Michael Chen",
            title: "UX/UI Design Lead at DesignHub",
            field: "design",
            avatar: "/api/placeholder/150/150",
            description: "Experienced design leader with expertise in user-centered design processes. Passionate about creating intuitive and accessible digital experiences.",
            yearsExperience: 10,
            mentees: 8,
            skills: ["UI Design", "UX Research", "Figma", "Adobe CC", "Prototyping"],
            about: "With a decade of experience in the design field, I've helped numerous companies create user-centered products that solve real problems. I'm particularly interested in mentoring designers who want to develop a strong design process and create more accessible digital experiences. My mentoring style focuses on building critical thinking skills through hands-on projects.",
            experience: [
                {
                    position: "UX/UI Design Lead",
                    company: "DesignHub",
                    time: "2019 - Present",
                    description: "Leading a team of designers to create coherent user experiences across multiple product lines."
                },
                {
                    position: "Senior Designer",
                    company: "CreativeSolutions",
                    time: "2015 - 2019",
                    description: "Designed and implemented user interfaces for web and mobile applications."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        },
        {
            id: 3,
            name: "Olivia Martinez",
            title: "Data Science Manager at DataCorp",
            field: "data",
            avatar: "/api/placeholder/150/150",
            description: "Experienced data scientist specializing in machine learning and AI. Passionate about using data to solve complex business problems.",
            yearsExperience: 7,
            mentees: 5,
            skills: ["Python", "Machine Learning", "SQL", "TensorFlow", "Data Visualization"],
            about: "I've spent the last 7 years working in data science, from startups to enterprise organizations. I love helping aspiring data scientists understand both the technical aspects and business implications of data work. My mentoring approach combines theoretical knowledge with practical, real-world applications focusing on end-to-end data projects.",
            experience: [
                {
                    position: "Data Science Manager",
                    company: "DataCorp",
                    time: "2022 - Present",
                    description: "Managing a team of data scientists working on various predictive modeling projects."
                },
                {
                    position: "Senior Data Scientist",
                    company: "AnalyticsPro",
                    time: "2018 - 2022",
                    description: "Developed machine learning models to solve complex business problems across various industries."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        },
        {
            id: 4,
            name: "David Wilson",
            title: "Product Manager at ProductLabs",
            field: "product",
            avatar: "/api/placeholder/150/150",
            description: "Strategic product leader with a background in both engineering and business. Focused on building user-centered products that solve real problems.",
            yearsExperience: 9,
            mentees: 7,
            skills: ["Product Strategy", "User Research", "Roadmapping", "Agile", "Growth"],
            about: "Having transitioned from engineering to product management, I bring a unique perspective to product development. I've launched multiple successful products from conception to market. I enjoy mentoring aspiring product managers and helping them develop the diverse skill set needed to excel in this field. My mentoring focuses on strategic thinking, user empathy, and effective communication.",
            experience: [
                {
                    position: "Product Manager",
                    company: "ProductLabs",
                    time: "2020 - Present",
                    description: "Leading product strategy and execution for a suite of B2B SaaS products."
                },
                {
                    position: "Associate Product Manager",
                    company: "TechStart",
                    time: "2016 - 2020",
                    description: "Managed product development process from concept to launch for mobile applications."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        },
        {
            id: 5,
            name: "Jennifer Lee",
            title: "Frontend Engineer at WebTech",
            field: "tech",
            avatar: "/api/placeholder/150/150",
            description: "Frontend specialist with expertise in performance optimization and accessibility. Advocate for clean code and user-centered development.",
            yearsExperience: 6,
            mentees: 10,
            skills: ["JavaScript", "React", "CSS", "Accessibility", "Performance"],
            about: "I specialize in creating performant, accessible, and beautiful user interfaces. Throughout my career, I've focused on bridging the gap between design and development to create seamless user experiences. I'm passionate about mentoring junior developers and helping them build a strong foundation in frontend development principles. My mentoring style emphasizes practical skills with a focus on accessibility and best practices.",
            experience: [
                {
                    position: "Frontend Engineer",
                    company: "WebTech",
                    time: "2020 - Present",
                    description: "Developing high-performance, accessible web applications using modern frontend technologies."
                },
                {
                    position: "UI Developer",
                    company: "DigitalAgency",
                    time: "2017 - 2020",
                    description: "Created responsive and interactive user interfaces for a variety of client projects."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        },
        {
            id: 6,
            name: "Alex Rodriguez",
            title: "Data Analyst at InsightData",
            field: "data",
            avatar: "/api/placeholder/150/150",
            description: "Data specialist focusing on business intelligence and data visualization. Passionate about making data accessible and actionable.",
            yearsExperience: 5,
            mentees: 6,
            skills: ["SQL", "Tableau", "Python", "Excel", "Data Modeling"],
            about: "I've spent my career helping businesses leverage their data to make better decisions. I specialize in turning complex data into clear, actionable insights through effective visualization and analysis. I enjoy mentoring those new to data analysis and helping them develop both technical skills and business acumen. My approach focuses on hands-on learning with real-world datasets and business problems.",
            experience: [
                {
                    position: "Data Analyst",
                    company: "InsightData",
                    time: "2021 - Present",
                    description: "Creating data visualizations and dashboards to help businesses understand and act on their data."
                },
                {
                    position: "Business Intelligence Analyst",
                    company: "MetricsCorp",
                    time: "2018 - 2021",
                    description: "Developed and maintained BI reports and dashboards for executive decision making."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        },
        {
            id: 7,
            name: "Priya Patel",
            title: "Product Designer at DesignForward",
            field: "design",
            avatar: "/api/placeholder/150/150",
            description: "Passionate product designer with experience in both digital and physical product design. Advocate for human-centered design processes.",
            yearsExperience: 7,
            mentees: 9,
            skills: ["Product Design", "UX Research", "Prototyping", "Design Systems", "Figma"],
            about: "I bridge the gap between user needs and business goals through thoughtful design. Throughout my career, I've designed products across various domains, from financial services to healthcare. I'm passionate about mentoring designers who want to make a real impact through their work. My mentoring approach emphasizes design thinking methods and a user-centered approach to problem-solving.",
            experience: [
                {
                    position: "Product Designer",
                    company: "DesignForward",
                    time: "2019 - Present",
                    description: "Leading design for key product initiatives using human-centered design methodologies."
                },
                {
                    position: "UX Designer",
                    company: "UserFirst",
                    time: "2016 - 2019",
                    description: "Created user-centered designs based on research and iterative testing."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        },
        {
            id: 8,
            name: "Marcus Johnson",
            title: "Backend Engineer at CloudTech",
            field: "tech",
            avatar: "/api/placeholder/150/150",
            description: "Backend specialist with expertise in distributed systems and cloud architecture. Passionate about building scalable and resilient services.",
            yearsExperience: 9,
            mentees: 8,
            skills: ["Java", "Spring", "Microservices", "AWS", "System Design"],
            about: "I specialize in designing and building backend systems that can scale to support millions of users. My experience spans from small startups to large tech companies, giving me a broad perspective on different approaches to backend development. I enjoy mentoring engineers who want to deepen their knowledge of system design and backend architecture. My mentoring style focuses on both theoretical concepts and practical implementation details.",
            experience: [
                {
                    position: "Backend Engineer",
                    company: "CloudTech",
                    time: "2018 - Present",
                    description: "Designing and implementing scalable backend services using Java and Spring Boot."
                },
                {
                    position: "Software Engineer",
                    company: "ServerSystems",
                    time: "2014 - 2018",
                    description: "Developed backend services for high-traffic web applications."
                }
            ],
            socials: {
                linkedin: "#",
                twitter: "#",
                github: "#"
            }
        }
    ];

    // Populate mentors grid
    function populateMentors(mentorsArray) {
        const mentorsGrid = document.getElementById('mentorsGrid');
        if (!mentorsGrid) return;
        
        mentorsGrid.innerHTML = '';
        
        mentorsArray.forEach(mentor => {
            const mentorCard = createMentorCard(mentor);
            mentorsGrid.appendChild(mentorCard);
        });
    }

    // Create mentor card
    function createMentorCard(mentor) {
        const card = document.createElement('div');
        card.className = 'mentor-card';
        card.setAttribute('data-field', mentor.field);
        card.setAttribute('data-mentor-id', mentor.id);
        
        card.innerHTML = `
            <div class="mentor-header">
                <div class="field-badge ${mentor.field}">${mentor.field}</div>
                <img src="${mentor.avatar}" alt="${mentor.name}" class="mentor-avatar">
                <h3 class="mentor-name">${mentor.name}</h3>
                <p class="mentor-title">${mentor.title}</p>
            </div>
            <div class="mentor-body">
                <p class="mentor-description">${mentor.description}</p>
                <div class="mentor-skills">
                    ${mentor.skills.slice(0, 3).map(skill => `<span class="skill-tag">${skill}</span>`).join('')}
                </div>
            </div>
            <div class="mentor-footer">
                <div class="experience">
                    <div class="experience-label">Experience</div>
                    <div class="experience-years">${mentor.yearsExperience} years</div>
                </div>
                <button class="select-btn" data-mentor-id="${mentor.id}">View Profile</button>
            </div>
        `;
        
        return card;
    }

    // Initialize mentors grid
    populateMentors(mentors);

    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    if (filterButtons.length) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                // Get filter value
                const filterValue = this.getAttribute('data-filter');
                
                // Filter mentors
                let filteredMentors;
                if (filterValue === 'all') {
                    filteredMentors = mentors;
                } else {
                    filteredMentors = mentors.filter(mentor => mentor.field === filterValue);
                }
                
                // Update mentors grid
                populateMentors(filteredMentors);
            });
        });
    }

    // Search functionality
    const searchInput = document.getElementById('mentorSearch');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                // If search is empty, reset to current filter
                const activeFilter = document.querySelector('.filter-btn.active');
                const filterValue = activeFilter.getAttribute('data-filter');
                
                let filteredMentors;
                if (filterValue === 'all') {
                    filteredMentors = mentors;
                } else {
                    filteredMentors = mentors.filter(mentor => mentor.field === filterValue);
                }
                
                populateMentors(filteredMentors);
            } else {
                // Search across all mentors, ignoring current filter
                const searchResults = mentors.filter(mentor => 
                    mentor.name.toLowerCase().includes(searchTerm) ||
                    mentor.title.toLowerCase().includes(searchTerm) ||
                    mentor.description.toLowerCase().includes(searchTerm) ||
                    mentor.skills.some(skill => skill.toLowerCase().includes(searchTerm))
                );
                
                populateMentors(searchResults);
            }
        });
    }

    // Mentor profile modal functionality
    const mentorModal = document.getElementById('mentorModal');
    const modalClose = document.querySelector('.modal-close');
    const modalOverlay = document.querySelector('.modal-overlay');
    
    // Delegate event listener for view profile buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('select-btn')) {
            const mentorId = parseInt(e.target.getAttribute('data-mentor-id'));
            openMentorModal(mentorId);
        }
    });
    
    // Open mentor modal
    function openMentorModal(mentorId) {
        const mentor = mentors.find(m => m.id === mentorId);
        if (!mentor) return;
        
        // Populate modal with mentor data
        document.getElementById('modalAvatar').src = mentor.avatar;
        document.getElementById('modalName').textContent = mentor.name;
        document.getElementById('modalTitle').textContent = mentor.title;
        
        const modalBadge = document.getElementById('modalBadge');
        modalBadge.textContent = mentor.field;
        modalBadge.className = `modal-badge ${mentor.field}`;
        
        document.getElementById('modalYears').textContent = mentor.yearsExperience;
        document.getElementById('modalMentees').textContent = mentor.mentees;
        
        // Social links
        document.getElementById('modalLinkedin').href = mentor.socials.linkedin;
        document.getElementById('modalTwitter').href = mentor.socials.twitter;
        document.getElementById('modalGithub').href = mentor.socials.github;
        
        // About section
        document.getElementById('modalAbout').textContent = mentor.about;
        
        // Skills section
        const skillsContainer = document.getElementById('modalSkills');
        skillsContainer.innerHTML = '';
        mentor.skills.forEach(skill => {
            const skillEl = document.createElement('div');
            skillEl.className = 'modal-skill';
            skillEl.innerHTML = `
                <div class="skill-icon">🔹</div>
                <div class="skill-name">${skill}</div>
            `;
            skillsContainer.appendChild(skillEl);
        });
        
        // Experience section
        const expContainer = document.getElementById('modalExperience');
        expContainer.innerHTML = '';
        mentor.experience.forEach(exp => {
            const expEl = document.createElement('div');
            expEl.className = 'experience-item';
            expEl.innerHTML = `
                <div class="exp-header">
                    <div>
                        <div class="exp-position">${exp.position}</div>
                        <div class="exp-company">${exp.company}</div>
                    </div>
                    <div class="exp-time">${exp.time}</div>
                </div>
                <div class="exp-description">${exp.description}</div>
            `;
            expContainer.appendChild(expEl);
        });
        
        // Store current mentor id for selection
        document.getElementById('selectMentorBtn').setAttribute('data-mentor-id', mentor.id);
        
        // Show modal
        mentorModal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }
    
    // Close modal function
    function closeMentorModal() {
        mentorModal.classList.remove('active');
        setTimeout(() => {
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }, 300);
    }
    
    // Modal close event listeners
    if (modalClose) {
        modalClose.addEventListener('click', closeMentorModal);
    }
    
    if (modalOverlay) {
        modalOverlay.addEventListener('click', closeMentorModal);
    }
    
    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mentorModal.classList.contains('active')) {
            closeMentorModal();
        }
    });
    
    // Select mentor functionality
    const selectMentorBtn = document.getElementById('selectMentorBtn');
    const successModal = document.getElementById('successModal');
    
    if (selectMentorBtn) {
        selectMentorBtn.addEventListener('click', function() {
            // Check if user is logged in
            const currentUser = JSON.parse(localStorage.getItem('rtcCurrentUser'));
            
            if (!currentUser) {
                // User is not logged in, redirect to signup
                alert('Please log in or create an account to select a mentor');
                window.location.href = 'signUp.html?redirect=mentorship';
                return;
            }
            
            // User is logged in, proceed with mentor selection
            const mentorId = parseInt(this.getAttribute('data-mentor-id'));
            const mentor = mentors.find(m => m.id === mentorId);
            
            if (mentor) {
                // Store mentor selection in user data
                currentUser.mentorId = mentorId;
                // Remove the new user flag if it exists
                if (currentUser.isNewUser) {
                    currentUser.isNewUser = false;
                }
                localStorage.setItem('rtcCurrentUser', JSON.stringify(currentUser));
                
                // Update selected mentor name in success modal
                document.getElementById('selectedMentorName').textContent = mentor.name;
                
                // Close mentor modal
                closeMentorModal();
                
                // Show success modal
                successModal.classList.add('active');
            }
        });
    }
    
    // Close success modal when clicking the button
    const closeSuccessBtn = document.querySelector('.success-modal .btn-primary');
    if (closeSuccessBtn) {
        closeSuccessBtn.addEventListener('click', function() {
            successModal.classList.remove('active');
        });
    }
    
    // Check for redirect from signup page
    function checkForRedirect() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('newuser') && urlParams.get('newuser') === 'true') {
            // Show welcome message for new users
            const currentUser = JSON.parse(localStorage.getItem('rtcCurrentUser'));
            if (currentUser && currentUser.firstName) {
                displayNewUserWelcome(currentUser.firstName);
            } else {
                displayNewUserWelcome();
            }
            
            // Remove the query parameter
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }
    
    // Display welcome message for new users
    function displayNewUserWelcome(name = "") {
        // Update the page description
        const pageDescription = document.querySelector('.page-description');
        if (pageDescription) {
            let welcomeText = "Welcome to RTC!";
            if (name) {
                welcomeText = `Welcome to RTC, ${name}!`;
            }
            pageDescription.innerHTML = `${welcomeText} As a new member, we encourage you to choose a mentor who can guide you on your tech journey. Browse through our mentors below, view their profiles, and select someone whose expertise aligns with your goals.`;
        }
        
        // Highlight the "All Fields" filter button with a pulsing effect
        const allFieldsBtn = document.querySelector('.filter-btn[data-filter="all"]');
        if (allFieldsBtn) {
            allFieldsBtn.classList.add('active');
            allFieldsBtn.style.animation = 'pulseGlow 1.5s infinite alternate';
            setTimeout(() => {
                allFieldsBtn.style.animation = '';
            }, 5000);
        }
    }
    
    // Check for new user or redirect
    checkForRedirect();
    
    // Check user authentication and update UI accordingly
    function checkUserAuthentication() {
        const currentUser = JSON.parse(localStorage.getItem('rtcCurrentUser'));
        const registerBtn = document.querySelector('.register-btn');
        
        if (currentUser) {
            // User is logged in
            if (registerBtn) {
                registerBtn.textContent = 'Logout';
                registerBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Clear user data
                    localStorage.removeItem('rtcCurrentUser');
                    alert('You have been logged out');
                    window.location.href = 'signUp.html';
                });
            }
            
            // Display user's name
            const headerContent = document.querySelector('.header-content');
            if (headerContent && !document.querySelector('.user-welcome')) {
                const userWelcome = document.createElement('div');
                userWelcome.classList.add('user-welcome');
                userWelcome.textContent = `Welcome, ${currentUser.firstName}!`;
                
                if (registerBtn) {
                    headerContent.insertBefore(userWelcome, registerBtn);
                } else {
                    headerContent.appendChild(userWelcome);
                }
            }
            
            // If user already has a mentor, show it
            if (currentUser.mentorId && !currentUser.isNewUser) {
                const mentor = mentors.find(m => m.id === currentUser.mentorId);
                if (mentor) {
                    const heroDescription = document.querySelector('.page-description');
                    if (heroDescription) {
                        heroDescription.innerHTML = `You are currently being mentored by <strong>${mentor.name}</strong>. You can view their profile or choose a different mentor below.`;
                    }
                }
            }
        } else {
            // User is not logged in, configure register button
            if (registerBtn) {
                registerBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = 'signUp.html';
                });
            }
        }
    }
});