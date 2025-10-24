$("document").ready(function () {
    $(".buySubscription--js").on('click', function (event) {
        event.preventDefault();
        var packageId = $(this).data('id');
        /*if ($(this).parent().find('input[name=packages]:checked').val() == '' || $(this).parent().find('input[name=packages]:checked').val() == 0 || $(this).parent().find('input[name=packages]:checked').val() == undefined) {
            $.mbsmessage(langLbl.selectPlan, true, 'alert--danger');
            return false;
        }*/
        
        if ($("#plan-container--js_"+ packageId).find('input[name=packages]:checked').val() == '' || $("#plan-container--js_"+ packageId).find('input[name=packages]:checked').val() == 0 || $("#plan-container--js_"+ packageId).find('input[name=packages]:checked').val() == undefined) {
            $.mbsmessage(langLbl.selectPlan, true, 'alert--danger');
            return false;
        }
        

        if (currentActivePlanId != undefined && currentActivePlanId == $("#plan-container--js_"+ packageId).find('input[name=packages]:checked').val()) {
            $.mbsmessage(langLbl.alreadyHaveThisPlan, true, 'alert--danger');
            return false;
        }

        /* $packageId = $(this).attr('data-id'); */

        $spplan_id = $("#plan-container--js_"+ packageId).find('input[name=packages]:checked').val();

        subscription.add($spplan_id, true);
        return false;
    });
    /* $(".buyFreeSubscription").on('click', function(event){
     event.preventDefault();
     $packageId = $(this).attr('data-id');
     
     subscription.add( $packageId, true , true);
     return false;
     }); */
});

function htmlDecode(input) {
    var e = document.createElement('div');
    e.innerHTML = input;
    return e.childNodes.length === 0 ? "" : e.childNodes[0].nodeValue;
}

/* [ NEW SUBSCRIPTION DESIGN UPDATE */
$("document").ready(function () {
    /* for subscription packages */
    if ($(window).width() < 1200) {
        $('.flex-colum__trigger-js').click(function () {
            if ($(this).hasClass('is-active')) {
                $(this).removeClass('is-active');
                $(this).siblings('.flex-colum__content-js').slideUp();
                return false;
            }
            $('.flex-colum__trigger-js').removeClass('is-active');
            $(this).addClass("is-active");
            $('.flex-colum__content-js').slideUp();
            $(this).siblings('.flex-colum__content-js').slideDown();
        });
    }


    /* for services tab */
    $(".tabs-content-js").hide(); //Hide all content
    $(".tabs-js li:first").addClass("is-active").show(); //Activate first tab
    $(".tabs-content-js:first").show(); //Show first tab content

    //On Click Event
    $(".tabs-js li").click(function () {
        $(".tabs-js li").removeClass("is-active"); //Remove any "active" class
        $(this).addClass("is-active"); //Add "active" class to selected tab
        $(".tabs-content-js").hide(); //Hide all tab content

        var activeTab = $(this).find("a").attr("href"); //Find the href attribute value to identify the active tab + content
        $(activeTab).fadeIn(); //Fade in the active ID content
        return false;
    });


    /* subscription hover */
    if ($(window).width() > 1200) {
        $(function () {
            $('.flex-colum.flex-colum--hovered').hover(function () {
                $('.flex-container').addClass('is-hover');
            }, function () {
                $('.flex-container').removeClass('is-hover');
            })
        })
    }

    if ($(window).width() > 1200) {
        var cellsHover = function () {
            var tds1 = $(".flex-container .flex-row").find('.flex-colum:eq(1)').add('.flex-container .flex-row:eq(1) .flex-colum:eq(1)');
            var tds2 = $(".flex-container .flex-row").find('.flex-colum:eq(2)').add('.flex-container .flex-row:eq(1) .flex-colum:eq(2)');
            var tds3 = $(".flex-container .flex-row").find('.flex-colum:eq(3)').add('.flex-container .flex-row:eq(1) .flex-colum:eq(3)');
            var tds4 = $(".flex-container .flex-row").find('.flex-colum:eq(4)').add('.flex-container .flex-row:eq(1) .flex-colum:eq(4)');
            var tds5 = $(".flex-container .flex-row").find('.flex-colum:eq(5)').add('.flex-container .flex-row:eq(1) .flex-colum:eq(5)');
            var tdsArr = [tds1, tds2, tds3, tds4, tds5];
            $.each(tdsArr, function (idx, val) {
                val.on('mouseover', function () {
                    val.removeClass('color1').addClass('color2');
                });
                val.on('mouseout', function () {
                    val.removeClass('color2').addClass('color1');
                });
            });
        };
        cellsHover();
    }
});
/* ] */