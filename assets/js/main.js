// Main JS placeholder
// Global functions
$(document).ready(function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
    
    // Confirm delete
    $('.confirm-delete').click(function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });
    
    // Tooltips
    $('[data-tooltip]').hover(function() {
        let text = $(this).data('tooltip');
        $(this).append('<div class="tooltip-text">' + text + '</div>');
    }, function() {
        $('.tooltip-text').remove();
    });
});

// AJAX Functions
function loadContent(url, target) {
    $.ajax({
        url: url,
        type: 'GET',
        success: function(data) {
            $(target).html(data);
        },
        error: function() {
            $(target).html('<div class="text-red-500">Error loading content</div>');
        }
    });
}

function saveQuizAnswer(questionId, answer) {
    $.ajax({
        url: '/api/save-quiz-answer.php',
        type: 'POST',
        data: {
            question_id: questionId,
            answer: answer,
            csrf_token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                $('#question-' + questionId).addClass('answered');
            }
        }
    });
}

function updateProgress(courseId, lessonId) {
    $.ajax({
        url: '/api/update-progress.php',
        type: 'POST',
        data: {
            course_id: courseId,
            lesson_id: lessonId
        },
        success: function(response) {
            if (response.progress) {
                $('.progress-bar').css('width', response.progress + '%');
                $('.progress-text').text(response.progress + '%');
            }
        }
    });
}

// Dark Mode Toggle
function toggleDarkMode() {
    if (localStorage.theme === 'dark') {
        localStorage.theme = 'light';
        document.documentElement.classList.remove('dark');
    } else {
        localStorage.theme = 'dark';
        document.documentElement.classList.add('dark');
    }
}

// Initialize dark mode
if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.documentElement.classList.add('dark');
} else {
    document.documentElement.classList.remove('dark');
}