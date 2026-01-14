<!-- Top Navbar Starts from here -->
<?php $site_navbar = new top_navbar(); ?>
<?php echo $site_navbar->view_top_nav_bar(); ?>
<!-- Top Navbar ends here -->

<style>
    .wrapper {
        background: #f4f5f9;
    }
    .bg-light,
    .social_bar {
        background-image: -webkit-linear-gradient(45deg, #261375 0%, #b30e24 100%);
        background-image: linear-gradient(45deg, #261375 0%, #b30e24 100%);
    }
</style>
<style>
       
        .privacy_content_main h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .privacy_content_main p {
            font-size: 16px;
            color: #555;
        }

        .privacy_content_main a {
            text-decoration: none;
            color: red;
            font-weight: bold;
            position: relative;
            transition: color 0.3s ease;
        }

        .privacy_content_main a::before {
            content: " ➔";
            animation: blink 1s infinite;
        }

        .privacy_content_main a:hover {
            color: #0056b3;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
    </style>

<div class="container">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="privacy_wrapper">
                <div class="privacy_content_main">
                    <h1>Tenders & Notices</h1>
                    <!-- <p>Notice for Engagement of an Agency for consultancy services for preparation of detailed project report for establishment of 1 Centre of Excellence CoE 5 Regional Centers RC and 14 Satellite Centers SC for promotion of sports across India. <a href="<?= base_url().'media/notice/GeM-Bidding-6635693.pdf' ?>" target="_blank"> Click Here To View/Download</a><a href="#" target="_blank"> Cancelled due to technical reasons.</a></p> -->
                </div>
                <div class="page-section">
                    <div class="container">
                        <div class="content_box">
                            <div class="page-wrap">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="tender-table">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Documents</th>
                                                <th>Bid Start Date</th>
                                                <th>Bid Closing Date</th>
                                                <th>Bid Publish Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>EOI for preparation of detailed project report for establishment of 1 Centre of Excellence (CoE), 5 Regional Centers (RC), and 14 Satellite Centers (SC) for training of selected Sportspersons and promotion of sports for CAPFs across India.</td>
                                                <td>Preparation of DPR for establishment of 1 CoE, 5 RC, and 14 SC for CAPFs across India and its subsequent functioning, HR Management, and related recruitment/management. Policies, legacy planning, technical and administrative functioning, etc.<br>Other details are contained in Request for Expression of Interest (REOI) document reference number  REOI/AIPSCB/2024-25/01 available at CPP Portal.<br><b>Mandatory:</b> EOI`s are to be submitted on the CPP portal only</br></td>
                                                <td><a href="<?= base_url().'media/notice/EOI.pdf' ?>" target="_blank">View/Download</a><br>Meeting Details: <a href="<?= base_url().'media/notice/link-of-web-meeting-of-aug-21-2024.docx' ?>" target="_blank">View</a></td>
                                                <td>08/09/2024</td>
                                                <td>16/09/2024</td>
                                                <td>02/08/2024</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Invitation of Quotations and Samples for Kit, Medals  and Trophies</td>
                                                <td>Quotation and samples for Kit, Medals, and Trophies are being invited for AIPSCB teams. Interested parties may share quotations at our<br><b>Email: </b>aipscb@gmail.com<br><b>Contact No: </b>01126883046</td>
                                                <td><b>Market Survey</b> <a href="<?= base_url().'media/notice/market-survey.pdf' ?>" target="_blank">View</a><br><br><b>Quotations For Polishing Trophies</b> <a href="<?= base_url().'media/notice/Quotations-for-polishing-trophies.pdf' ?>" target="_blank">View</a><br><br><b>Seeking quotations for Making New Medals</b><a href="<?= base_url().'media/notice/seeking-quotations-for-making-new-medals.pdf' ?>" target="_blank">View</a></td>
                                                <td>11/08/2024</td>
                                                <td>23/08/2024</td>
                                                <td>-</td>
                                            </tr>
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>