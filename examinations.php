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
 
    <!-- Widget 1: Examination -->
    <div class="widget-main">
        <div class="widget-main-title">
            <h4 class="widget-title">Examination</h4>
        </div>
        <div class="widget-inner">
            <ul class="mixitup-controls">
                <li onclick="showContent('dir-evaluations', this)" class="active">Director - Evaluations</li>
                <li onclick="showContent('addl-controller', this)">Addl Controller of Examinations</li>
                <li onclick="showContent('controller-exam', this)">Controller of Examination</li>
                <li onclick="showContent('exam-online', this)">Exam Section Online Services</li>
            </ul>
        </div>
    </div>
 
    <!-- Widget 2: Affiliated Colleges -->
    <div class="widget-main">
        <div class="widget-main-title">
            <h4 class="widget-title">Affiliated Colleges</h4>
        </div>
        <div class="widget-inner">
            <ul class="mixitup-controls">
                <li onclick="showContent('east-godavari', this)">East Godavari</li>
                <li onclick="showContent('west-godavari', this)">West Godavari</li>
                <li onclick="showContent('krishna', this)">Krishna</li>
                <li onclick="showContent('guntur', this)">Guntur</li>
                <li onclick="showContent('prakasam', this)">Prakasam</li>
                <li onclick="showContent('autonomous', this)">List Of Autonomous Colleges</li>
            </ul>
        </div>
    </div>
 
    <!-- Widget 3: Downloads -->
    <div class="widget-main">
        <div class="widget-main-title">
            <h4 class="widget-title">Downloads</h4>
        </div>
        <div class="widget-inner">
            <ul class="mixitup-controls">
                <li onclick="showContent('exam-fees', this)">Examinations Fees – 23-9-2019</li>
                <li onclick="showContent('malpractice', this)">JNTUK Malpractice Guidelines</li>
                <li onclick="showContent('phd-awardees', this)">Ph.D Awardees List 2016-2019</li>
                <li onclick="showContent('ugc-2f', this)">2F of UGC</li>
                <li onclick="showContent('ugc-12b', this)">12B of UGC</li>
                <li onclick="showContent('it-policies', this)">IT Policies</li>
                <li onclick="showContent('syllabus', this)">Syllabus</li>
            </ul>
        </div>
    </div>
 
</div><!-- end col-md-3 -->
 
 
<div class="col-md-9">
    <div class="row">
        <div class="col-md-12">
            <div class="event-container clearfix">
 
                <!-- ══════════════════════════
                     EXAMINATION — content boxes
                ══════════════════════════ -->
 
                <div id="dir-evaluations" class="content-box" style="display:block;">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"></path></svg>
                        </div>Director - Evaluations
                    </h2>
                    <p>Content about Director - Evaluations goes here.</p>
                </div>
 
                <div id="addl-controller" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"></path></svg>
                        </div>Addl Controller of Examinations
                    </h2>
                    <p>Content about Addl Controller of Examinations goes here.</p>
                </div>
 
                <div id="controller-exam" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"></path></svg>
                        </div>Controller of Examination
                    </h2>
                    <p>Content about Controller of Examination goes here.</p>
                </div>
 
                <div id="exam-online" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V6h16v12zM6 10h2v2H6zm0 4h8v2H6zm4-4h8v2h-8z"></path></svg>
                        </div>Exam Section Online Services
                    </h2>
                    <p>Content about Exam Section Online Services goes here.</p>
                </div>
 
                <!-- ══════════════════════════
                     AFFILIATED COLLEGES
                ══════════════════════════ -->
 
                <div id="east-godavari" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        </div>East Godavari
                    </h2>
                    <p>List of affiliated colleges in East Godavari district goes here.</p>
                </div>
 
                <div id="west-godavari" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        </div>West Godavari
                    </h2>
                    <p>List of affiliated colleges in West Godavari district goes here.</p>
                </div>
 
                <div id="krishna" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        </div>Krishna
                    </h2>
                    <p>List of affiliated colleges in Krishna district goes here.</p>
                </div>
 
                <div id="guntur" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        </div>Guntur
                    </h2>
                    <p>List of affiliated colleges in Guntur district goes here.</p>
                </div>
 
                <div id="prakasam" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        </div>Prakasam
                    </h2>
                    <p>List of affiliated colleges in Prakasam district goes here.</p>
                </div>
 
                <div id="autonomous" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"></path></svg>
                        </div>List Of Autonomous Colleges
                    </h2>
                    <p>List of Autonomous Colleges goes here.</p>
                </div>
 
                <!-- ══════════════════════════
                     DOWNLOADS
                ══════════════════════════ -->
 
                <div id="exam-fees" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"></path></svg>
                        </div>Examinations Fees – 23-9-2019
                    </h2>
                    <p><a href="#">Download Examinations Fees PDF</a></p>
                </div>
 
                <div id="malpractice" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"></path></svg>
                        </div>JNTUK Malpractice Guidelines
                    </h2>
                    <p><a href="#">Download JNTUK Malpractice Guidelines PDF</a></p>
                </div>
 
                <div id="phd-awardees" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"></path></svg>
                        </div>Ph.D Awardees List 2016-2019
                    </h2>
                    <p><a href="#">Download Ph.D Awardees List PDF</a></p>
                </div>
 
                <div id="ugc-2f" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"></path></svg>
                        </div>2F of UGC
                    </h2>
                    <p><a href="#">Download 2F of UGC PDF</a></p>
                </div>
 
                <div id="ugc-12b" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"></path></svg>
                        </div>12B of UGC
                    </h2>
                    <p><a href="#">Download 12B of UGC PDF</a></p>
                </div>
 
                <div id="it-policies" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"></path></svg>
                        </div>IT Policies
                    </h2>
                    <p><a href="#">Download IT Policies PDF</a></p>
                </div>
 
                <div id="syllabus" class="content-box">
                    <h2 class="event-title">
                        <div class="panel-heading-icon">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"></path></svg>
                        </div>Syllabus
                    </h2>
                    <p><a href="#">Download Syllabus PDF</a></p>
                </div>
 
            </div><!-- end event-container -->
        </div>
    </div>
</div><!-- end col-md-9 --><!-- end col-md-9 -->
 
        </div> 
    </div>
   <?php include('includes/footer.php');?>
</body>
</html>