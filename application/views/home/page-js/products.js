
$(document).ready(function () {
	loadSliders();
	/* alert(singleFeaturedProduct); */
	/* home page main slider */


	$('.js-collection-corner').slick(getSlickSliderSettings(5, 1, langLbl.layoutDirection));

	/*Tabs*/
	$(".tabs-content-js").hide();
	$(".tabs--flat-js li:first").addClass("is-active").show();
	$(".tabs-content-js:first").show();
	$(".tabs--flat-js li").click(function () {
		$(".tabs--flat-js li").removeClass("is-active");
		$(this).addClass("is-active");
		$(".tabs-content-js").hide();
		var activeTab = $(this).find("a").attr("href");
		$(activeTab).fadeIn();
		return false;
		setSlider();
	});

});

loadSliders = function () {
	var rtlmode = false;
	if (langLbl.layoutDirection == 'rtl') {
		rtlmode = true;
	}
	$('.js-hero-slider').slick({
		dots: true,
                autoplay: true,
		arrows: true,
		infinite: false,
		speed: 400,
		slidesToShow: 1,
		slidesToScroll: 1,
		rtl: rtlmode
	});

	$('.featured-item-js').slick({
		centerMode: true,
		centerPadding: '26%',
		slidesToShow: 1,
		rtl: rtlmode,
		responsive: [{
			breakpoint: 768,
			settings: {
				arrows: false,
				centerMode: true,
				centerPadding: '5%',
				slidesToShow: 3
			}

		},
			{
				breakpoint: 500,
				settings: {
					arrows: false,
					centerMode: true,
					centerPadding: '0%',
					slidesToShow: 1
				}

			}
		]
	});

	$('.fashion-corner-js').slick({
		dots: false,
		arrows: false,
		autoplay: true,
		pauseOnHover: true,
		slidesToShow: 6,
		rtl: rtlmode,
		responsive: [{
			breakpoint: 1025,
			settings: {
				arrows: false,
				slidesToShow: 3,
			}
		},
			{
				breakpoint: 500,
				settings: {
					arrows: false,
					slidesToShow: 1,
				}
			}
		]
	});






	$('.site-caraousel-3-js').slick({
		dots: false,
		arrows: true,
		infinite: false,
		speed: 300,
		rtl: rtlmode,
		slidesToShow: 3,
		slidesToScroll: 1,
		prevArrow: '<a data-role="none" class="slick-prev" aria-label="previous"></a>',
		nextArrow: '<a data-role="none" class="slick-next" aria-label="next"></a>',
		responsive: [

			{
				breakpoint: 1399,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1,
				}
			},
			{
				breakpoint: 1199,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1,
					arrows: false,
					dots: true,
				}
			},
			{
				breakpoint: 1023,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
					dots: true,
				}
			},
			{
				breakpoint: 767,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
					arrows: false,
					dots: true,

				}
			}
		]
	});

	$('.site-caraousel-5-js').slick({
		dots: false,
		arrows: true,
		infinite: false,
		speed: 300,
		rtl: rtlmode,
		slidesToShow: 5,
		slidesToScroll: 1,
		prevArrow: '<a data-role="none" class="slick-prev" aria-label="previous"></a>',
		nextArrow: '<a data-role="none" class="slick-next" aria-label="next"></a>',
		responsive: [{
			breakpoint: 1199,
			settings: {
				slidesToShow: 4,
				slidesToScroll: 1,
				infinite: true,
				dots: true,
				arrows: false,
			}
		},
			{
				breakpoint: 1023,
				settings: {
					slidesToShow: 3,
					slidesToScroll: 1,
				arrows: false,
					dots: true,

				}
			},
			{
				breakpoint: 600,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1,
				arrows: false,
					dots: true,
				}
			}
		]
	});

	$('.site-caraousel-7-js').slick({
		dots: false,
		arrows: true,
		infinite: false,
		speed: 300,
		rtl: rtlmode,
		slidesToShow: 7,
		slidesToScroll: 1,
		prevArrow: '<a data-role="none" class="slick-prev" aria-label="previous"></a>',
		nextArrow: '<a data-role="none" class="slick-next" aria-label="next"></a>',
		responsive: [{
			breakpoint: 1199,
			settings: {
				slidesToShow: 4,
				slidesToScroll: 1,
				infinite: true,
				dots: true,
				arrows: false,
			}
		},
		{
			breakpoint: 1023,
			settings: {
				slidesToShow: 3,
				slidesToScroll: 1,
				arrows: false,
				dots: true,

			}
		},
		{
			breakpoint: 767,
			settings: {
				slidesToShow: 2,
				slidesToScroll: 1,
				arrows: false,
				dots: true,
			}
		}
		]
	});
	/* PRODUCT SLIDER */
	$('.site-caraousel-js').slick({
		dots: false,
		arrows: true,
		rtl: rtlmode,
		infinite: false,
		speed: 300,
		slidesToShow: 6,
		slidesToScroll: 1,
		prevArrow: '<a data-role="none" class="slick-prev" aria-label="previous"></a>',
		nextArrow: '<a data-role="none" class="slick-next" aria-label="next"></a>',
		responsive: [{
			breakpoint: 1599,
			settings: {
				slidesToShow: 5,
				slidesToScroll: 1,
			}
		},

			{
				breakpoint: 1199,
				settings: {
					slidesToShow: 4,
					slidesToScroll: 1,
					arrows: false,
					dots: true,
				}
			},
			{
				breakpoint: 1023,
				settings: {
					slidesToShow: 3,
					slidesToScroll: 1,
					arrows: false,
					dots: true,
				}
			},
			{
				breakpoint: 767,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1,
					arrows: false,
					dots: true,

				}
			}
		]
	});
	$('.site-caraousel-1-js').slick({
		dots: true,
		arrows: true,
		infinite: false,
		speed: 300,
		slidesToShow: 1,
		rtl: rtlmode,
		slidesToScroll: 1,
		appendArrows: '.caraousel-controls-js',
		prevArrow: '<a data-role="none" class="slick-prev" aria-label="previous"></a>',
		nextArrow: '<a data-role="none" class="slick-next" aria-label="next"></a>',
		appendDots: '.caraousel-controls-js',

		responsive: [{
			breakpoint: 1199,
			settings: {
				slidesToShow: 1,
				slidesToScroll: 1,
				infinite: true,
				dots: true,

			}
		},
			{
				breakpoint: 1023,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,


				}
			},
			{
				breakpoint: 767,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,

				}
			}
		]
	});


}

getCollections = function () {
	fcom.updateWithAjax(fcom.makeUrl('Home', 'loadCollections'), '', function (t) {
		$(document).trigger('close.mbsmessage');
		var pl_1 = $.parseHTML(t.homePageProdLayout1);
		$("#homePageProdLayout1").append(pl_1);
		$("#homePageProdLayout1").removeClass("skeleton");



		var sprod = $.parseHTML(t.sponsoredProds);
		$("#sponsoredProds").append(sprod);
		$("#sponsoredProds").removeClass("skeleton");


		var pl_2 = $.parseHTML(t.homePageProdLayout2);
		$("#homePageProdLayout2").append(pl_2);
		$("#homePageProdLayout2").removeClass("skeleton");

		var shopl_1 = $.parseHTML(t.homePageShopLayout1);
		$("#homePageShopLayout1").append(shopl_1);
		$("#homePageShopLayout1").removeClass("skeleton");


		var catl_1 = $.parseHTML(t.homePageCatLayout1);
		$("#homePageCatLayout1").append(catl_1);
		$("#homePageCatLayout1").removeClass("skeleton");

		var catl_2 = $.parseHTML(t.homePageCatLayout2);
		$("#homePageCatLayout2").append(catl_2);
		$("#homePageCatLayout2").removeClass("skeleton");

		var sshops = $.parseHTML(t.sponsoredShops);
		$("#sponsoredShops").append(sshops);
		$("#sponsoredShops").removeClass("skeleton");

		var cta = $.parseHTML(t.homePagecta);
		$("#homePagecta").append(cta);
		$("#homePagecta").removeClass("skeleton");

		var pl_3 = $.parseHTML(t.homePageProdLayout3);
		$("#homePageProdLayout3").append(pl_3);
		$("#homePageProdLayout3").removeClass("skeleton");

		var pl_4 = $.parseHTML(t.homePageProdLayout4);
		$("#homePageProdLayout4").append(pl_4);
		$("#homePageProdLayout4").removeClass("skeleton");

		var brandl_1 = $.parseHTML(t.homePageBrandLayout1);
		$("#homePageBrandLayout1").append(brandl_1);
		$("#homePageBrandLayout1").removeClass("skeleton");
		loadSliders();
	});
	return false;


}

resendOtp = function (userId, getOtpOnly = 0) {
	$.mbsmessage(langLbl.processing, false, 'alert--process');
	fcom.ajax(fcom.makeUrl('GuestUser', 'resendOtp', [userId, getOtpOnly]), '', function (t) {
		t = $.parseJSON(t);
		if (1 > t.status) {
			$.mbsmessage(t.msg, false, 'alert--danger');
			return false;
		}
		$.mbsmessage(t.msg, true, 'alert--success');
		startOtpInterval();
	});
	return false;
};

validateOtp = function (frm) {
	if (!$(frm).validate()) return;
	var data = fcom.frmData(frm);
	fcom.ajax(fcom.makeUrl('GuestUser', 'validateOtp'), data, function (t) {
		t = $.parseJSON(t);
		if (1 == t.status) {
			window.location.href = t.redirectUrl;
		} else {
			invalidOtpField();
		}
	});
	return false;
};