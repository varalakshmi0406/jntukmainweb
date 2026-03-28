<!DOCTYPE html>
<html class="no-js" lang="en"> 
<?php include('includes/head.php');?>
<body>
<?php include('includes/header.php');?>
         <div class="container">
        <div class="page-title clearfix">
            <div class="row">
                <div class="col-md-12">
                    <h6><a href="index.html">Home</a></h6>
                    <h6><span class="page-active">About</span></h6>
                </div>
            </div>
        </div>
    </div>
   <div class="container inner-pages">
        <div class="row">

            <div class="col-md-3">

                <div class="widget-main">
                    <div class="widget-main-title">
                        <h4 class="widget-title">About JNTUK</h4>
                    </div>
                    <div class="widget-inner">
                       <ul class="mixitup-controls">
                            <li onclick="showContent('about', this)">About</li>
                            <li onclick="showContent('governance', this)">Governance, Leadership and Management</li>
                            <li onclick="showContent('swoc', this)">SWOC</li>
                            <li onclick="showContent('strategy', this)">Strategy Development and Deployment</li>
                            <li onclick="showContent('bodies', this)">Institutional Bodies</li>
                            <li onclick="showContent('hierarchy', this)">Governing Hierarchy</li>
                            <li onclick="showContent('song', this)">University Song</li>
                            <li onclick="showContent('mou', this)">MoU's & Tie Ups</li>
                        </ul>
                    </div> 
                </div> 
                <div class="widget-main">
                    <div class="widget-main-title">
                        <h4 class="widget-title">Acts</h4>
                    </div>
                    <div class="widget-inner">
                        <ul class="mixitup-controls">
                            <li onclick="showContent('rti',this)">RTI Act</li>
                            <li onclick="showContent('antiragging',this)">Anti Ragging</li>
                            <li onclick="showContent('act',this)">JNTUK Act & Statutes</li>
                        </ul>
                    </div> 
                </div> 
            </div> 
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-12">
                    <div class="event-container clearfix">
                        <div id="about" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"></path></svg>
                            </div>About JNTUK</h2>
                           <div class="course-image"><img src="images/about.jpg"></div>
                            <p>Jawaharlal Nehru Technological University Kakinada (JNTUK) is established in the year 2008 vide ACT NO. 30 OF 2008 by the State of ANDHRA PRADESH. The University grew out of the College of Engineering Vizagapatnam founded by the Government of the composite Madras State in the year 1946. Spread over a sprawling campus of 100 acres in the port city of Kakinada, the college became a constituent of JNTU, Hyderabad in 1972. Subject to the trifurcation of the JNTU Hyderabad, it was notified as JNTUK Kakinada by the act of legislature in 2008.</p>
                            <p>The jurisdiction of JNTU Kakinada extends over the districts of East Godavari, Kakinada, Konaseema, West Godavari, Eluru, NTR, Krishna, Guntur, Palnadu, Bapatla and Prakasam. The University has 159 affiliated colleges under the jurisdiction of these 11 districts. The University serves approximately 2.3 lakh students across more than 50 bachelor programs, over 120 master programs, and various Ph.D. programs. It offers Engineering and Pharmacy courses in both Under Graduate and Post Graduate Programs, as well as Management programs. The University and colleges are governed by the rules and guidelines provided by the Higher Education Department of AP and AP State Council for Higher Education from time to time. JNTUK has produced highly professional and competitive engineers by infusing greater quality and content into the curriculum and educating students with appropriate skills suitable for a rapidly challenging industrial scenario.</p>
                            <p>To improve the Quality of Technical Education, faculty are encouraged to participate actively in a number of national programmes like the Teacher Quality Improvement Programme, University-Industry Interaction through consultancy, Continuing Education Programmes, and Expansion of infrastructure facilities for Emerging Technologies. University has established higher learning institutes such as Institute of Science and Technology (IST), School of Food Technology(SFT) and School of Management Studies(SMS).</p>
                            <p>The University is also offering Research Programmes in all disciplines of engineering and sciences both Full time and External registrations. With many professional colleges coming up in private sector, the need has arisen to improve the quality of teaching. It necessitates providing continuous refresher courses to the teachers for updating and acquiring additional skills in new areas.</p>
                            <p>The University Board of Studies is composed with reputed persons from Higher Learning Institutes and industry and revises its course structure and syllabi regularly for every three years. In 2015, JNTUK started offering customized MOOCS with the support from senior faculty of IITs, NITs and industry persons and offered various courses to its affiliated colleges. To enhance and focus on research, the University has established a Research and Development Cell and Research Centres in affiliated colleges and provided Scholarships for fulltime Research Scholars to increase number of in-house researchers.</p>

                        </div>
                        <div id="governance" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4l5 2.18V11c0 3.5-2.33 6.79-5 7.93-2.67-1.14-5-4.43-5-7.93V7.18L12 5z"></path></svg>
                            </div>Governance, Leadership and Management</h2>
                            <div class="gov-tab-buttons">
                                <button class="gov-tab-btn active" onclick="showGovTab('governance-overview')">Institutional Vision and Leadership</button>
                                <button class="gov-tab-btn" onclick="showGovTab('leadership')">Core Values</button>
                                <button class="gov-tab-btn" onclick="showGovTab('management')">Institutional Values and Best Practices</button>
                            </div>
                            <div id="governance-overview" class="gov-tab-content active">
                                <h3>Institutional Vision and Leadership</h3>
                                <div class="vision-section">
                                    <h4 class="section-heading">Vision</h4>
                                    <p>The University is primarily promoting quality of education in the areas of Science, Technology, Engineering, and Management (STEM) as four academic pillars of education, to excel in teaching, learning, research, consultancy, and placements through innovative practices with a global perspective.</p>
                                </div>
                                <div class="mission-section">
                                    <h4 class="section-heading">Mission</h4>
                                    <p>The University is moving forward with a mission of promoting excellence, access, inclusion, and relevance in quality in Science, Technology, Engineering, and Management, namely</p>
                                    <ul class="mission-list">
                                        <li>Design an Industry relevant curriculum from time to time with a Global perspective.</li>
                                        <li>Promoting quality education by embracing ICT delivery mechanism with continuous pedagogy through e-learning mechanism.</li>
                                        <li>Spread across for industry collaborations with a focus on pre-training and placements for technology transfer to society.</li>
                                        <li>Establishing centers of excellence to promote research and innovations in multidisciplinary areas to bring in patent culture and consultancy practices.</li>
                                        <li>International Collaborations for student outreach — Facilitating international students to study in JNTUK to infuse cross-culture learning practices.</li>
                                        <li>Academic Excellence, Research &amp; Innovation, People Technology &amp; Creativity, Social &amp; Environmental Responsibility, Human &amp; Intellectual Knowledge.</li>
                                    </ul>
                                </div>
                            </div>
                            <div id="leadership" class="gov-tab-content">
                                <h3>Core Values</h3>
                                <p>Academic Excellence, Research & Innovation, People Technology & Creativity, Social & Environmental Responsibility, Human & Intellectual Knowledge.</p>
                                <p>
                                The University instills the thought that it is fully capable of orienting knowledge and information in a scientific manner in the minds of the young people. JNTUK aims at helping the students population avail quality education with latest technologies in an IT-savvy environment and core engineering industries. It gives the students an opportunity to study the subject they want. They can choose from numerous undergraduate, postgraduate and Doctoral programs of different disciplines like Engineering, Management, Pharmacy, Food Technology, Biotechnology etc.. Interactive classrooms, well equipped laboratories, sports facility of national standards, natural beauty, places with spiritual essence and the entire site filled with artifacts not only provide the best learning platform to the students but also ensures that they are made.</p>
                                <p>
                                The Vision, Mission, Goals and Objectives reflect the nature of Governance and decision making of the University. The Governance of the institution is carried out with the support of statutory bodies constituted as per the state university norms. The participation of Teachers at different administrative tasks and actions is quite effective as expressive from that the Head of Institution with a great level of satisfaction whilst this decentralized Governance is easing out the responsibilities.</p>
                                <p>
                                JNTUK has formulated a comprehensive and progressive two-decade strategic plan, in tune with its Vision and Mission, to become a leading teaching-cum-research Institute through a standard system of education, with more emphasis on fundamentals, after an exhaustive self-examination by all its stakeholders, including external experts from HEIs. Smooth functioning of any institution depends on the resolutions and minutes discussed in respective bodies/ cells/ committees. The University has constituted different cells and committees for the successful implementation of the resolutions. JNTUK provides welfare measures for the benefit of the faculty and the supporting staff. The IQAC directorate along with the Directorate of Academic Planning within the University monitors and reviews the Teaching-Learning process regularly. Further, for the development of the institution in respect of quality enhancement, value addition and sustainability, the conceptual ideas obtained from the stakeholders are analyzed and synthesized and formulated, which in turn tailored to requirements.</p>
                            </div>
                            <div id="management" class="gov-tab-content">
                                <h3>Institutional Values and Best Practices</h3>
                                <p>An exclusive directorate “Directorate of Empowerment of Women and Grievances” was established by Jawaharlal Nehru Technological University Kakinada to empower and safeguard the rights of female fraternity of the University. Jawaharlal Nehru Technological University, Kakinada provides the following</p>
                                <p>facilities for the safety and security of girl students.</p>
                                <ul>
                                    <li>Well-trained and vigilant women security guards stationed across the campus.</li>
                                    <li>Security checkpoints at all campus entries and exits.</li>
                                    <li>CC camera surveillance campus.</li>
                                    <li>Extensive surveillance network with 24×7 monitored control rooms.</li>
                                    <li>Rotational duty by all faculty members for discipline and security.</li>
                                </ul>
                                <p>JNTUK supports two best practices as:</p>
                                <ul>
                                    <li>Conduct of University Examinations through electronic distribution of question papers by ensuring Confidentiality, Speed, and Security among the number of students in JNTUK.</li>
                                    <li>Contribution to Society Through Extension or Research: Innovation and Incubation Culture in University.</li>
                                    <li>For differently disabled students, our Institution has provided basic amenities such as ramps, wheelchairs, etc. The students of the college also take an active part in community service in and outside the college, which helps the students to develop a compassionate attitude towards others.</li>
                                </ul>
                            </div>
                        </div>
                        <div id="swoc" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"></path></svg>
                            </div>SWOC </h2>
                            <div class="gov-tab-buttons">
                                <button class="gov-tab-btn active" onclick="showGovTab('Institutional-overview')">Institutional Strength</button>
                                <button class="gov-tab-btn" onclick="showGovTab('Weakness')">Institutional Weakness</button>
                                <button class="gov-tab-btn" onclick="showGovTab('Opportunity')"> Institutional Opportunity</button>
                                <button class="gov-tab-btn" onclick="showGovTab('Challenge')">Institutional Challenge</button>
                            </div>
                            <div id="Institutional-overview" class="gov-tab-content active">
                                <h3>Institutional Strength</h3>
                                    <ul class="mission-list">
                                        <li>JNTU Kakinada is the largest technological university in the state of Andhra Pradesh. JNTU Kakinada is managing a large affiliation system.</li>
                                        <li>JNTUK is offering quality technical education with regular curriculum revision every three years and currently offers the curriculum with an emphasis on skill-oriented courses, Internships, community service projects, and multidisciplinary courses.</li>
                                        <li>Highly motivated, renowned faculty (50% of the regular faculty members have Ph.D. degrees from IITs, IISC, and NITs) with strong work ethics and commitment to quality education, positive morale, and commitment are the backbones of the Institution.</li>
                                        <li>The best rankers of the state in the state-level entrance examinations will get admission into various units of the University.</li>
                                        <li>The University produced 447 PhDs, 745 research publications in referred journals, and 236 conference proceedings/book chapters during the assessment period.</li>
                                        <li>JNTUK and its constituent colleges have sanctioned Research projects and establishments worth Rs. 896 Lakhs during the assessment period 2017-18 to 2021-22. Internal revenue generation through Industrial consultancy stands at Rs. 94 Lakhs on average per year.</li>
                                        <li>JNTUK has a large alumni network spread over the globe and donated an amount of Rs. 2.5 crores during the assessment period for various infrastructure development activities.</li>
                                    </ul>
                            </div>
                            <div id="Weakness" class="gov-tab-content">
                                <h3>Institutional Weakness</h3>
                                <ul class="mission-list">
                                        <li>All the departments are not actively involved in the consultancy activities.</li>
                                        <li>In some of the departments, there is limited Industry-Institute interaction.</li>
                                        <li>Limited collaborative PG programs with Industry and International Institutions.</li>
                                        <li>The introduction of new PG programs requires additional resources in the form of teaching faculty, library, and equipment.</li>
                                        <li>Practical skills are to be updated for the technical staff.</li>
                                        <li>Students admitted are from different attainment levels due to Government policies, and some students have rural backgrounds. Considerable efforts are needed to be put under the Equity Action Plan (EAP).</li>
                                        <li>Faculty attainment levels are also different and need to be honed under EAP.</li>
                                        <li>Gaps exist in faculty member’s level of exposure to industry practices and industry requirements.</li>
                                </ul>
                            </div>
                            <div id="Opportunity" class="gov-tab-content">
                                <h3>Institutional Opportunity</h3>
                                <ul class="mission-list">
                                        <li>Kakinada has been declared a petroleum corridor, opening up possibilities for better employment, and starting new PG, Executive Ph.D. programs with industry collaboration and joint research with the oil industry.</li>
                                        <li>Faculty can utilize the expertise of distinguished and prominent alumni of JNTUK for better networking and improved consultancy.</li>
                                        <li>Being a member of the IUCEE consortium presents a great opportunity for exposure to US Professors and Institutions, for competence enhancements, faculty exchange, etc.</li>
                                        <li>Possibilities of more TOT (Training of Trainees) programs for all faculty by our trained faculty, by US professors, and industry mission 10X programs as part of collaborative programs with Wipro.</li>

                                        <li>Opportunities for lifelong learning, skills development, quality enhancements, etc., for faculty, staff, and students through either fully funded or subsidized deputation programs or internships.</li>
                                        <li>The institute-industry interaction is showing an increasing trend of collaboration with several industries like BEL, Honeywell, Tejas Network Lab, CYIENT, and Computer Society Corporation, etc., enabling new, collaborative PG, Ph.D., Labs, and Centers of Excellence.</li>
                                        <li>More opportunities exist to receive grants and research funds from organizations like AICTE, MHRD, DST, DBT, DRDL, TEQIP, etc.</li>
                                        <li>Huge Alumni Base, many of whom are occupying strategic positions in industries and government and are also mostly abroad, which can result in substantial mobilization of resources.</li>
                                        <li>Promoting entrepreneurship among students to enable more employment for social upliftment.s</li>
                                </ul>
                            </div>
                            <div id="Challenge" class="gov-tab-content">
                                <h3>Institutional Challenge</h3>
                                <ul>
                                    <li>A threat of trained faculty migrating to regional and internationally located private, and Government Universities, especially to foreign universities.</li>
                                    <li>Rapidly advancing technology results in equipment getting outdated, requiring huge resources for replacement.</li>
                                    <li>The constant need for improving facilities, financial support, and industry interaction that will increase employability.</li>
                                </ul>
                                
                            </div>
                        </div>
                        <div id="strategy" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                                <svg viewBox="0 0 24 24"><path d="M3.5 18.49l6-6.01 4 4L22 6.92l-1.41-1.41-7.09 7.97-4-4L2 16.99l1.5 1.5z"></path></svg>
                              </div>Strategy Development and Deployment </h2>
                            
                                <h3>STRATEGIC GROWTH PLANS 2018-23</h3>
                                <p>
                                    JNTUK has formulated a comprehensive and progressive two-decade strategic plan, in tune with its Vision and Mission, to become a leading teaching-cum-research Institute through a standard system of education, with more emphasis on fundamentals, after an exhaustive self-examination by all its stakeholders, including external experts from HEIs.
                                </p>
                                <!-- STRATEGY I -->
                                <h3>STRATEGY - I</h3>
                                <p><strong>To impart Personnel Skills and Ethical Values for Sustainable Development of the Nation.</strong></p>
                                <ul>
                                    <li>Establish multidisciplinary centers to offer innovative, flexible PG, PhD and direct PhD (after BE/B.Tech.) programs in high-demand areas.</li>
                                    <li>State-of-the-art equipment, educational tools, and library resources for high-quality learning environment.</li>
                                    <li>Continuous upgradation of classrooms, campus ambience, and infrastructure.</li>
                                    <li>Attract students from other states and countries through unique facilities and academic excellence.</li>
                                </ul>
                                <!-- STRATEGY II -->
                                <h3>STRATEGY - II</h3>
                                <p><strong>To create Research & Industry oriented centers of excellence in all engineering disciplines.</strong></p>
                                <ol>
                                    <li>Provide need and merit-based assistantships for PG, PhD, and direct PhD scholars.</li>
                                    <li>Enhance academic success through a rich, caring, and challenging environment.</li>
                                    <li>Improve employability through finishing school programs focusing on communication, soft skills, and professional skills.</li>
                                    <li>Ensure participation of women and socially/academically disadvantaged students.</li>
                                    <li>Promote leadership, ethics, entrepreneurship, and social responsibility.</li>
                                    <li>Establish incubation centers and provide seed funding for innovation and product development.</li>
                                </ol>
                                <!-- STRATEGY III -->
                                <h3>STRATEGY - III</h3>
                                <p><strong>To be a renowned IPR generator and repository for innovative technologies.</strong></p>
                                <ol>
                                    <li>Recruit and retain faculty with merit-based incentives and rewards.</li>
                                    <li>Appoint senior faculty capable of leading research and achieving excellence, utilizing alumni network.</li>
                                    <li>Build cohesive teams to meet academic, research, and consultancy goals.</li>
                                    <li>Strengthen industry interaction, research collaborations, consultancy, and institutional networking.</li>
                                </ol>
                                <!-- STRATEGY IV -->
                                <h3>STRATEGY - IV</h3>
                                <p><strong>To develop Research and Industry oriented technical talent.</strong></p>
                                <ol>
                                    <li>Enhance Industry-Institution interaction through MOUs for research, training, and technology transfer.</li>
                                    <li>Increase internal revenue generation to improve facilities and performance-based compensation.</li>
                                </ol>
                                <!-- STRATEGY V -->
                                <h3>STRATEGY - V</h3>
                                <p><strong>To benchmark globally the academic & research output.</strong></p>
                                <ol>
                                    <li>Provide opportunities for UG, PG, and PhD students in industrial research and consultancy projects.</li>
                                    <li>Improve faculty and staff competence through seminars, workshops, conferences, and training programs in India and abroad.</li>
                                </ol>
                           
                        </div>
                        <div id="bodies" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"></path></svg></div>Institutional Bodies </h2>
                            <p>JNTUK has in place all the bodies and committees that enable participation of all stakeholders in decision making and implementation process. As per JNTUK, there is an established academic and administrative hierarchy set up with well-defined roles and responsibilities of administrators, teachers, and employees. Policies are framed for various aspects of administration. There are policies and guidelines like Research Promotion Policy, IPR Policy, and Consultancy Policy, etc.</p>

                            <p>There are two types of functional units: Academic and Administrative in order to achieve the vision, mission, and strategic planning of the University:</p>

                            <h3>Academic Functioning:</h3>

                            <p>JNTUK has various schools which work together to meet interdisciplinary approach for scholarly learning and innovation. Each institute is headed by a Director/Principal having overall leadership responsibility for the School. The Director/Principal is also responsible for policy level involvement and decisions pertaining to Programs of the concerned Institutes.</p>

                            <p>Director/Principal of various institutions have operational leadership responsibility for day to day administration and functioning of classes and courses in different programmes including quality and effectiveness of Teaching-Learning, monitoring progress of the students, interacting with the parents, managing the examinations, etc.</p>

                            <p>For academic monitoring and approval of Programmes, the University has two statutory bodies:</p>

                            <p>Board of Studies (BOS) that looks after all curricular matters of the respective programmes/departments. The BoS updates the existing program curriculum and also initiate proposal for introduction of any new program. The minutes of the BOS are presented before the Academic Council for consideration and approval.</p>

                            <p>The Academic Senate is the principal academic body of the University for the approval of all academic matters.</p>

                            <h3>Administrative Functioning</h3>

                            <p>JNTUK has an Administrative Unit, headed by a registrar which functions in close collaboration with the Academic Unit for the routine operations of the University.</p>

                            <p>Under the Registrar, Joint Registrar (JR) and Deputy Registrar (DR) monitor and maintain accounts, engineering and infrastructure, personnel services, purchasing, warehousing, equipment repair, printing, etc.</p>

                            <p>The University has a Finance Committee to consider the accounts and financial estimates of the University and submit them for approval to the EC which is headed by the VC of the University and the Registrar as member secretary.</p>
                        </div>
                        <div id="hierarchy" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                                <svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"></path></svg>
                              </div>Governing Hierarchy </h2>
                        </div>
                        <div id="song" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                                <svg viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"></path></svg>
                              </div>University Song</h2> 
                        </div>
                        <div id="mou" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                                <svg viewBox="0 0 24 24"><path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"></path></svg></div>
                                MoU's & Tie Ups</h2> 
                        </div>
                        <div id="rti" class="content-box">
                            <h2 class="event-title"><div class="panel-heading-icon">
                                <svg viewBox="0 0 24 24"><path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"></path></svg></div>
                               RTI Act </h2> 

                        </div>
                        <div id="antiragging" class="content-box">
                            <h2 class="event-title">
                                <div class="panel-heading-icon"><svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"></path></svg></div>
                               Anti Ragging </h2> 
                        </div>
                        <div id="act" class="content-box">
                        <h2 class="event-title">
                                <div class="panel-heading-icon"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"></path></svg></div>
                               JNTUK Act Content </h2> </div>
                    </div>
                </div>
                </div>
            </div> 
        </div> 
    </div>
   <?php include('includes/footer.php');?>
</body>
</html>