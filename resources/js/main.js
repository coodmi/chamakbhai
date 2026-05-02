// Global variables for timer rotation system
let countdownInterval = null;
let rotationInterval = null;
let activeTimers = [];
let currentTimerIndex = 0;
let isTransitioning = false;

$(document).ready(function() {
    var headerHeight = $('header').outerHeight();
    $('main').css('padding-top', headerHeight + 'px');

    // Job name Sub string
    $('.job-item-name').each(function(){
        var jobName = $(this).text();
        if (jobName.length > 20) {
            var modifiedJobName = jobName.substring(0, 20) + '...';
            $(this).text(modifiedJobName);
        }
    });

    // Initialize countdown timer immediately
    initCountdownTimer();
});

// Handle page visibility changes to maintain timer persistence
document.addEventListener('visibilitychange', function() {
    if (!document.hidden && activeTimers.length > 0) {
        // Page became visible again, ensure timer is still running
        if (!countdownInterval) {
            const endTime = parseTimerEndTime(activeTimers[currentTimerIndex]);
            if (endTime) {
                startCountdown(endTime);
            }
        }
    }
});

// Handle page unload to clean up timers
window.addEventListener('beforeunload', function() {
    cleanupTimers();
});

// Countdown Timer Functionality with Rotation
function initCountdownTimer() {
    // First priority: Use preloaded window data for instant access
    if (window.promoTimerEnabled && window.promoTimerData && window.promoTimerData.length > 0) {
        activeTimers = window.promoTimerData;
        currentTimerIndex = 0;

        // Timer is already visible from server-side rendering
        // Apply custom colors for the first timer
        applyCustomColors(activeTimers[currentTimerIndex]);

        // Create timer indicators if multiple timers
        if (activeTimers.length > 1) {
            createTimerIndicators();
            startTimerRotation();
        } else {
            // Single timer - start countdown immediately
            const endTime = parseTimerEndTime(activeTimers[0]);
            if (endTime) {
                startCountdown(endTime);
            }
        }
        return;
    }

    // Second priority: Check if timer data is available from DOM data attributes
    const $countdownBar = $('#promoCountdownBar');
    const serverTimersData = $countdownBar.data('timers');

    if (serverTimersData && serverTimersData.length > 0) {
        // Use server-side rendered data for immediate display
        activeTimers = serverTimersData;
        currentTimerIndex = parseInt($countdownBar.data('current-index')) || 0;

        // Timer is already visible from server-side rendering
        // Apply custom colors for the first timer
        applyCustomColors(activeTimers[currentTimerIndex]);

        // Create timer indicators if multiple timers
        if (activeTimers.length > 1) {
            createTimerIndicators();
            startTimerRotation();
        } else {
            // Single timer - start countdown immediately
            const endTime = parseTimerEndTime(activeTimers[0]);
            if (endTime) {
                startCountdown(endTime);
            }
        }
    } else {
        // Fallback to API call if no server-side data (shouldn't happen normally)
        getCountdownData().then(function(response) {
            if (response && response.enabled && response.timers && response.timers.length > 0) {
                activeTimers = response.timers;
                currentTimerIndex = 0;

                // Show the countdown bar
                $('#promoCountdownBar').show();

                // Create timer indicators if multiple timers
                if (activeTimers.length > 1) {
                    createTimerIndicators();
                    startTimerRotation();
                } else {
                    // Single timer - no rotation needed
                    displayTimer(activeTimers[0]);
                    const endTime = parseTimerEndTime(activeTimers[0]);
                    if (endTime) {
                        startCountdown(endTime);
                    }
                }
            } else {
                $('#promoCountdownBar').hide();
            }
        }).catch(function(error) {
            console.log('Countdown timer initialization failed:', error);
            $('#promoCountdownBar').hide();
        });
    }
}

// Timer Rotation Functions
function startTimerRotation() {
    // For server-side rendered timers, the first timer is already displayed
    // Just start the countdown and set up rotation
    const endTime = parseTimerEndTime(activeTimers[currentTimerIndex]);
    if (endTime) {
        startCountdown(endTime);
    }
    updateTimerIndicators();

    // Set up rotation interval (12 seconds per timer)
    rotationInterval = setInterval(function() {
        if (!isTransitioning && activeTimers.length > 1) {
            switchToNextTimer();
        }
    }, 12000);
}

function switchToNextTimer() {
    isTransitioning = true;

    // Add fade-out class for smooth transition
    $('#promoCountdownBar').addClass('timer-fade-out');

    setTimeout(function() {
        // Move to next timer
        currentTimerIndex = (currentTimerIndex + 1) % activeTimers.length;

        // Display new timer
        displayTimer(activeTimers[currentTimerIndex]);
        updateTimerIndicators();

        // Start countdown for new timer
        const endTime = parseTimerEndTime(activeTimers[currentTimerIndex]);
        if (endTime) {
            startCountdown(endTime);
        }

        // Remove fade-out and add fade-in
        $('#promoCountdownBar').removeClass('timer-fade-out').addClass('timer-fade-in');

        setTimeout(function() {
            $('#promoCountdownBar').removeClass('timer-fade-in');
            isTransitioning = false;
        }, 500);

    }, 400);
}

function displayTimer(timer) {
    // Update promotional text
    $('#promoText').text(timer.promoText);

    // Remove all variant classes first
    $('#promoCountdownBar').removeClass('variant-gradient-glass variant-solid-modern variant-animated-pulse variant-minimalist-clean');

    // Apply variant class (convert underscores to hyphens)
    const variant = timer.variant || 'gradient_glass';
    const variantClass = `variant-${variant.replace(/_/g, '-')}`;
    $('#promoCountdownBar').addClass(variantClass);

    // Apply custom colors based on variant
    applyCustomColors(timer);
}

function applyCustomColors(timer) {
    const $countdownBar = $('#promoCountdownBar');
    const variant = timer.variant || 'gradient_glass';

    // Reset any inline styles first
    $countdownBar.css('background', '');
    $countdownBar.css('border-color', '');
    $('#promoText').css('color', '');
    $('.timer-label').css('color', '');
    $('.timer-display').css('background', '');
    $('.promo-icon').css('background', '');
    $('.promo-content').css('background', '');
    $('.countdown-timer').css('background', '');

    // Apply custom background color if specified and different from default
    if (timer.backgroundColor && timer.backgroundColor !== '#9144ff') {
        switch (variant) {
            case 'gradient_glass':
                $countdownBar.css('background',
                    `linear-gradient(135deg, ${timer.backgroundColor} 0%, ${timer.backgroundColor}dd 100%) !important`);
                break;
            case 'solid_modern':
                $countdownBar.css('background', `${timer.backgroundColor} !important`);
                break;
            case 'animated_pulse':
                $countdownBar.css('background',
                    `linear-gradient(45deg, ${timer.backgroundColor}, ${timer.backgroundColor}dd, ${timer.backgroundColor}) !important`);
                break;
            case 'minimalist_clean':
                $countdownBar.css('border-color', timer.backgroundColor);
                $('.countdown-timer').css('background', timer.backgroundColor);
                $('.promo-icon').css('background', timer.backgroundColor);
                $('.promo-content').css('border-left-color', timer.backgroundColor);
                break;
        }
    }

    // Apply custom text color if specified and different from default
    if (timer.textColor && timer.textColor !== '#ffffff') {
        $('#promoText').css('color', `${timer.textColor} !important`);

        // Apply text color based on variant structure
        if (variant === 'minimalist_clean') {
            // For minimalist variant, only apply to promo text (timer stays white on colored background)
            $('#promoText').css('color', `${timer.textColor} !important`);
        } else {
            // For other variants, apply to both promo text and timer label
            $('.timer-label').css('color', `${timer.textColor} !important`);
        }
    }
}



function getCountdownData() {
    // Fetch countdown data from API
    return $.ajax({
        url: '/api/promotional-timer/active',
        method: 'GET',
        dataType: 'json'
    }).then(function(data) {
        return data;
    }).catch(function() {
        // Return disabled state if API fails
        return {
            enabled: false
        };
    });
}

// Timer Indicators Functions
function createTimerIndicators() {
    const indicatorsHtml = `
        <div class="timer-indicators">
            ${activeTimers.map((_, index) =>
                `<span class="indicator ${index === 0 ? 'active' : ''}" data-index="${index}"></span>`
            ).join('')}
        </div>
    `;

    // Add indicators to the countdown timer section
    $('.countdown-timer').append(indicatorsHtml);

    // Add click handlers for manual timer switching
    $('.indicator').on('click', function() {
        if (!isTransitioning) {
            const targetIndex = parseInt($(this).data('index'));
            if (targetIndex !== currentTimerIndex) {
                switchToTimer(targetIndex);
            }
        }
    });
}

function updateTimerIndicators() {
    $('.indicator').removeClass('active');
    $(`.indicator[data-index="${currentTimerIndex}"]`).addClass('active');
}

function switchToTimer(targetIndex) {
    if (targetIndex === currentTimerIndex || isTransitioning) return;

    isTransitioning = true;

    // Reset rotation interval
    if (rotationInterval) {
        clearInterval(rotationInterval);
    }

    // Add fade-out class for smooth transition
    $('#promoCountdownBar').addClass('timer-fade-out');

    setTimeout(function() {
        // Switch to target timer
        currentTimerIndex = targetIndex;

        // Display new timer
        displayTimer(activeTimers[currentTimerIndex]);
        updateTimerIndicators();

        // Start countdown for new timer
        const endTime = parseTimerEndTime(activeTimers[currentTimerIndex]);
        if (endTime) {
            startCountdown(endTime);
        }

        // Remove fade-out and add fade-in
        $('#promoCountdownBar').removeClass('timer-fade-out').addClass('timer-fade-in');

        setTimeout(function() {
            $('#promoCountdownBar').removeClass('timer-fade-in');
            isTransitioning = false;

            // Restart rotation interval
            rotationInterval = setInterval(function() {
                if (!isTransitioning && activeTimers.length > 1) {
                    switchToNextTimer();
                }
            }, 12000);
        }, 500);

    }, 400);
}

// Enhanced countdown function with robust date parsing
function startCountdown(endTime) {
    // Clear any existing countdown interval
    if (countdownInterval) {
        clearInterval(countdownInterval);
        countdownInterval = null;
    }

    // Validate endTime
    if (!endTime || isNaN(endTime)) {
        console.error('Invalid endTime provided to startCountdown:', endTime);
        return;
    }

    // Initial calculation and display
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = endTime - now;

        if (distance < 0) {
            clearInterval(countdownInterval);
            countdownInterval = null;

            // If this was the last timer and it expired, hide the bar
            if (activeTimers.length === 1) {
                $('#promoCountdownBar').fadeOut();
            }
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Update the display
        $('#days').text(String(days).padStart(2, '0'));
        $('#hours').text(String(hours).padStart(2, '0'));
        $('#minutes').text(String(minutes).padStart(2, '0'));
        $('#seconds').text(String(seconds).padStart(2, '0'));
    }

    // Run immediately
    updateCountdown();

    // Then run every second
    countdownInterval = setInterval(updateCountdown, 1000);
}

// Helper function to safely parse date from timer data
function parseTimerEndTime(timer) {
    if (!timer || !timer.endTime) {
        console.error('Timer or endTime is missing:', timer);
        return null;
    }

    let endTime;
    try {
        // Handle different possible formats
        if (typeof timer.endTime === 'string') {
            endTime = new Date(timer.endTime).getTime();
        } else if (typeof timer.endTime === 'number') {
            endTime = timer.endTime;
        } else {
            endTime = new Date(timer.endTime).getTime();
        }

        if (isNaN(endTime)) {
            console.error('Failed to parse endTime:', timer.endTime);
            return null;
        }

        return endTime;
    } catch (error) {
        console.error('Error parsing timer endTime:', error, timer.endTime);
        return null;
    }
}

// Cleanup function
function cleanupTimers() {
    if (countdownInterval) {
        clearInterval(countdownInterval);
        countdownInterval = null;
    }

    if (rotationInterval) {
        clearInterval(rotationInterval);
        rotationInterval = null;
    }

    // Remove indicators
    $('.timer-indicators').remove();
}




// Navbar Toggle Button For Mini Device
$('.nav-toggle-btn').click(function() {
    $('.nav-items-wrapper').toggleClass('menu-visible');
    $('body').toggleClass('body-overflow');
});

//Home Slider Js
$('.home-items-wrapper').owlCarousel({
    loop:true,
    margin:0,
    dots: true,
    nav:true,
    autoplay: 3000,
    smartSpeed: 1000,
    responsiveClass:true,
    responsive:{
        0:{
            items:1,
        },
        600:{
            items:1,
        },
        1000:{
            items:1,
        }
    }
});

// Courses Slider Js
$('.course-items-wrapper').owlCarousel({
    loop: true,
    margin: 10,
    dots: false,
    nav: true,
    autoplay: 3000,
    smartSpeed: 1000,
    responsiveClass:true,
    responsive: {
        0: {
            items: 1
        },
        600: {
            items: 2
        },
        767: {
            items: 3
        },
        1100: {
            items: 4
        }
    }
});

// Custom Owl Carousel for Home Page Courses
$('.custom-owl-carousel').owlCarousel({
    loop: true,
    margin: 20,
    dots: true,
    nav: true,
    autoplay: 4000,
    smartSpeed: 1000,
    responsiveClass: true,
    navText: [
        '<i class="fas fa-chevron-left"></i>',
        '<i class="fas fa-chevron-right"></i>'
    ],
    responsive: {
        0: {
            items: 1,
            margin: 15
        },
        576: {
            items: 2,
            margin: 15
        },
        768: {
            items: 3,
            margin: 20
        },
        1200: {
            items: 4,
            margin: 20
        }
    }
});


// Testimonial Slider Js
$('.testimonial-items-wrapper').owlCarousel({
    loop: true,
    margin: 10,
    dots: true,
    nav: false,
    autoplay: 3000,
    smartSpeed: 1000,
    responsiveClass:true,
    responsive: {
        0: {
            items: 1
        },
        600: {
            items: 1
        },
        1000: {
            items: 2
        }
    }
});

//Client Slider JS
$('.client-items-wrapper').owlCarousel({
  loop: true,
  margin: 0,
  nav: false,
  dots: false,
  responsiveClass: true,
  autoplay: true,
  smartSpeed:1000,
  responsive: {
    0: {
      items: 1
    },
    400: {
      items: 2
    },
    600: {
      items: 3
    },
    991: {
      items: 4
    },
    1100: {
      items: 5
    }
  }
  
});

//Course details project Slider Js
$('.cd-project-items-wrapper').owlCarousel({
    loop:true,
    margin:10,
    dots: false,
    nav:true,
    autoplay: 3000,
    smartSpeed: 1000,
    responsiveClass:true,
    responsive:{
        0:{
            items:1,
        },
        600:{
            items:1,
        },
        1000:{
            items:2,
        }
    }
});

//Talent profile Slider Js
$('.talent-profile-items-wrapper').owlCarousel({
    loop:true,
    margin:10,
    dots: false,
    nav:true,
    autoplay: 3000,
    smartSpeed: 1000,
    responsiveClass:true,
    responsive:{
        0:{
            items:1,
        },
        600:{
            items:2,
        },
        1000:{
            items:3,
        }
    }
});