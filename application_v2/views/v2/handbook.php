
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 
<!--- For handbook -->
<link rel="stylesheet" href="assets/css/wow_book.css">
<style>
  /* #Start aipscb events book css Written by Kumar on 19-August-2019 */

  .section-title span {
    font-family: 'glacial_indifferencebold';
    color: #d49c49;
    font-size: 22px;
    letter-spacing: 1px;
    margin-bottom: 15px;
    display: block;
  }

  .section-title .title {
      font-size: 30px;
      text-transform: capitalize;
      font-family: 'glacial_indifferencebold';
      line-height: 38px;
  }


  /* Support for IE 9 and above */
  @media screen and (min-width:0\0) and (min-resolution: +72dpi) {
      html,body,.section-title .title,.section-title span,.location_block .text h6,.home .home-inner h1 {
          font-family: Arial !important;
          font-size: 14px;
      }

      .venue_table .table {
          margin-bottom: 15px !important;
      }
  }


  .book_container {
      width: 100%;
      padding-top: 50px;
  }

  .wowbook-toolbar {
      position: fixed;
      width: 100%;
      bottom: 0;
      right: 0;
      left: 0;
  }
  /* #End aipscb events book css */

  html {
      font-family: 'Lato', sans-serif;
      -ms-text-size-adjust: 100%;
      -webkit-text-size-adjust: 100%;
      box-sizing: border-box;
      -ms-overflow-style: scrollbar;
      -webkit-tap-highlight-color: transparent;
  }

  body {
      font-family: 'Lato', sans-serif;
      color: #212529;
      background-color: #fff;
      font-weight: 400;
      font-size: 14px;
      line-height: 1.42857143;
      overflow-x: hidden !important;
  }
</style>
</head>
<!--- End handbook css -->

<body>
<section class="event-gallery-section bg-white">
    <div class="container">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="section-title top_45 text-center">
                <p class="section-tag">| Technical Handbook</p>
                <h2 class="section-title">AIPSCB in WPFG - 2023</h2>
            </div>
            <div class="book_container">
                <div class="features">
                    <div class="book_page">
                        <img class="book_thumb" src="assets/img/aipscb-2019-events/page-0.jpg" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</body>
</html>


 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="assets/js/wow_book.min.js"></script>   
  <script src="assets/js/imglazyload.js"></script>
 <script>

   var fullUrl = window.location.href;
   var baseUrl = fullUrl.substring(0, fullUrl.lastIndexOf('/') + 1);

    $path = baseUrl; 
    imageBookPath = baseUrl+"assets/images/aipscb-2019-events";
    $(".book_thumb").attr("src", imageBookPath+"/page-0.jpg")

    $(function() {
        $('.features').wowBook({
            width: 595 * 2,
            height: 622,
            pageCount: 24,
            firstPageNumber: 3,
            flipSound: false,
            images: imageBookPath + "/page-{{x}}.jpg",
            centeredWhenClosed: true,
            hardcovers: true,
            style: "wowbook-cs-white",
            toolbar: "lastLeft, left, currentPage, right, lastRight, zoomin, zoomout, slideshow, fullscreen",
            perspective: 4000,
            responsiveHandleWidth: 50,
            updateBrowserURL: false,
            scaleToFit: ".book_container"
        });
    });
  </script>



