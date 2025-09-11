 //arrow-up
 $(window).scroll(function(){
    if(window.scrollY > 200){
        $(".fa-arrow-up").fadeIn(2000)
    }else{
        $(".fa-arrow-up").fadeOut(2000) 
    }
})
$(".fa-arrow-up").click(function(){
    window.scrollTo({
        top:0,
        behavior:"smooth"
    })
})
// Sticky Navbar
$(window).scroll(function () {
    if ($(this).scrollTop() > 40) {
        $('.navbar').addClass('sticky-top');
    } else {
        $('.navbar').removeClass('sticky-top');
    }
})

$(document).ready(function() {
    $(".navbar-toggler").click(function() {
      $("#navbarCollapse").slideToggle(300);
    });
  });



drop-down
const $dropdown = $(".dropdown");
    const $dropdownToggle = $(".dropdown-toggle");
    const $dropdownMenu = $(".dropdown-menu");
    const showClass = "show";
    
    $(window).on("load resize", function() {
        if (this.matchMedia("(min-width: 992px)").matches) {
            $dropdown.hover(
            function() {
                const $this = $(this);
                $this.addClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "true");
                $this.find($dropdownMenu).addClass(showClass);
            },
            function() {
                const $this = $(this);
                $this.removeClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "false");
                $this.find($dropdownMenu).removeClass(showClass);
            }
            );
        } else {
            $dropdown.off("mouseenter mouseleave");
        }
    });


// function showVideo() {
//     document.getElementById("videoFrame").src = "https://www.youtube.com/embed/0DEa_aIH6es?list=PLZ5zEGbaMXXWsB4rL674dSs3K4B_95pOk"
//     document.getElementById("videoFrame").style.display = "block";
// }

// function watchVideo(videoId) {
//     window.location.href = "video.html?id=" + "https://www.youtube.com/embed/0DEa_aIH6es?list=PLZ5zEGbaMXXWsB4rL674dSs3K4B_95pOk";
// }



const urlParams = new URLSearchParams(window.location.search);
        const videoId = urlParams.get('id');

        if (videoId) {
            document.getElementById("videoFrame").src = "https://www.youtube.com/embed/0DEa_aIH6es?list=PLZ5zEGbaMXXWsB4rL674dSs3K4B_95pOk" 
            + videoId;
        } else {
            document.body.innerHTML = "<h3>لم يتم العثور على الفيديو!</h3>";
        }

        function watchVideo(videoId) {
            window.location.href = "courses.html?id=" + videoId;
        }