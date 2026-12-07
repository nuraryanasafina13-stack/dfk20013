
/**
 * @package		Mb2 Content
 * @author		Mariusz Boloz (http://mb2extensions.com)
 * @copyright	Copyright (C) 2018 Mariusz Boloz (http://mb2extensions.com). All rights reserved
 * @license		Commercial (http://codecanyon.net/licenses)
**/
jQuery(document).ready(function($){$('.mb2content-slider').each(function(){slider=$(this).find('.mb2content-list');block_mb2content_slider(slider)});function block_mb2content_slider(slider){isItems=slider.data('items');isMargin=slider.data('margin');isLoop=slider.data('loop')==0?!1:!0;isNav=slider.data('nav')==0?!1:!0;isDots=slider.data('dots')==0?!1:!0;isAutoplay=slider.data('autoplay')==0?!1:!0;isPauseTime=slider.data('pausetime');isAnimTime=slider.data('animtime');var is2res=isItems>2?2:isItems;var is3res=isItems>3?3:isItems;var is4res=isItems>5?5:isItems;isRes={0:{items:1},600:{items:is2res},780:{items:is3res},1000:{items:is4res}};var isRtl=$('body').hasClass('dir-rtl')?!0:!1;slider.owlCarousel({items:isItems,margin:isMargin,loop:isLoop,nav:isNav,dots:isDots,autoplay:isAutoplay,responsive:isRes,autoplayHoverPause:!0,autoplayTimeout:isPauseTime,smartSpeed:isAnimTime,rtl:isRtl,navText:['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>']})}})