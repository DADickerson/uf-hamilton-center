<?php
$current_date = date('Ymd');
$events = get_field('featured_events');

if(empty($events)): 
    $args = array(
        'post_type' => 'events',
        'fields' => 'ids',
        'posts_per_page' => 1, 
        'meta_query' => array(
            array(
                'key' => 'date',
                'value' => $current_date,
                'compare' => '>=', 
                'type' => 'DATE'
            )
        ),
        'orderby' => 'meta_value',
        'meta_key' => 'date',
        'order' => 'ASC'
    );
    
    $events = get_posts($args);
endif;
?>

<?php if($events): ?>
<!-- Featured Events 
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
        
		<?php if(get_field('featured_title')): ?>
		<h2 class="uk-text-center uk-h2 title" uk-scrollspy="cls: uk-animation-fade; delay: 750"><?php echo get_field('featured_title'); ?></h2>
		<?php endif; ?>
		
		
		<div class="uk-width-3-4@m uk-align-center">
			<?php 
			$i=1; 
			foreach($events as $event): 
				include(TEMPLATEPATH . '/parts/event-loop.php');			
				$i++; 
			endforeach; 
			?>
		</div>
		
		<p class="uk-align-center uk-text-center"><a href="<?php echo home_url(); ?>/events/" class="uk-button">View More</a></p>
	
	</div>
</div>

<script>
document.querySelectorAll('.addEventButton').forEach(button => {
    button.addEventListener('click', function() {
        // Get event details from data attributes
        const title = this.getAttribute('data-title');
        const dateString = this.getAttribute('data-date');
        const startTimeString = this.getAttribute('data-start-time');
        const endTimeString = this.getAttribute('data-end-time');
        const location = this.getAttribute('data-location');

        // Parse start time
        const startTime = parseTime(startTimeString);

        // Parse end time
        const endTime = parseTime(endTimeString);

        // Parse date
        const dateParts = dateString.split('.');
        const year = parseInt(dateParts[2]);
        const month = parseInt(dateParts[0]);
        const day = parseInt(dateParts[1]);
        const startDate = new Date(year, month - 1, day);

        // Create and populate the calendar event
        const calendarEvent = {
            title: title,
            start: new Date(startDate.getTime() + startTime.getTime()),
            end: new Date(startDate.getTime() + endTime.getTime()),
            location: location
        };

        // Generate and download the .ics file
        downloadICS(calendarEvent);
    });
});

function parseTime(timeString) {
    const [hourMinute, amPm] = timeString.split(' ');
    const [hour, minute] = hourMinute.split(':');
    let hourValue = parseInt(hour, 10);
    if (amPm === 'pm') {
        hourValue += 12;
    }
    return new Date(0, 0, 0, hourValue, parseInt(minute, 10));
}

function downloadICS(event) {
    // Create the iCalendar (.ics) content
    const content = `BEGIN:VCALENDAR
BEGIN:VEVENT
SUMMARY:${event.title}
DTSTART:${formatDateTime(event.start)}
DTEND:${formatDateTime(event.end)}
LOCATION:${event.location}
END:VEVENT
END:VCALENDAR`;

    // Create a Blob object containing the iCalendar content
    const blob = new Blob([content], { type: 'text/calendar;charset=utf-8' });

    // Create a URL for the Blob object
    const url = URL.createObjectURL(blob);

    // Create a link element to trigger the download
    const link = document.createElement('a');
    link.href = url;
    link.download = `${event.title}.ics`; // File name for the .ics file
    document.body.appendChild(link);

    // Click the link to trigger the download
    link.click();

    // Clean up: remove the link and revoke the URL
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

function formatDateTime(date) {
    const pad = (num) => num.toString().padStart(2, '0');
    const year = date.getFullYear();
    const month = pad(date.getMonth() + 1);
    const day = pad(date.getDate());
    const hours = pad(date.getHours());
    const minutes = pad(date.getMinutes());
    return `${year}${month}${day}T${hours}${minutes}00`;
}
</script>
<?php endif; ?>