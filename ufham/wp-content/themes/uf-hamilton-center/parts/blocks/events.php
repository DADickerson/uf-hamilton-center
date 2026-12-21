<?php
$current_date = date('Ymd');


if(get_field('events_type')=='Restricted'):
	$courses = get_field('events');
else:
	$args = array(
	    'post_type' => 'events',
	    'fields' => 'ids',
	    'posts_per_page' => -1, 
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

$args2 = array(
    'post_type' => 'events',
    'fields' => 'ids',
    'posts_per_page' => -1, 
    'meta_query' => array(
        array(
            'key' => 'date',
            'value' => $current_date,
            'compare' => '<', 
            'type' => 'DATE'
        )
    ),
    'orderby' => 'meta_value',
    'meta_key' => 'date',
    'order' => 'DESC'
);

$past_events = get_posts($args2);
?>
<!-- Featured Events 
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
			
		<div uk-grid uk-filter="target: .js-filter">
			<div class="uk-width-auto@m">
				
				<div class="uk-margin">
					<form class="uk-search uk-search-default search-event">
						<span class="uk-search-icon-flip" uk-search-icon></span>
						<input class="uk-search-input" type="search" placeholder="Search" aria-label="Search" id="searchInput" style="border:0;">
					</form>
				</div>
				
				<div class="uk-margin" uk-filter-control><a href="#" class="uk-button uk-button-primary uk-width-1-1" id="view-all-btn">View All Events</a></div>
				
				<hr style="background-color:#ddd; margin:25px 0;" />
				
				<?php
				if ( ! is_admin() ):
				
					if($events):
					echo '<h3 class="uk-margin-small">Upcoming Events</h3>';
					$unique_months_years = array();
					foreach ($events as $event) {
					    $event_date = get_field('date', $event);
					    $month_year = date('Ym', strtotime($event_date));
					    
					    if (!in_array($month_year, $unique_months_years)) {
					        $unique_months_years[] = $month_year;
					    }
					}
					
					// Sort the unique months-years array
					sort($unique_months_years);	
					echo '<ul id="upcoming-events-nav" class="uk-nav uk-nav-default">';
						foreach ($unique_months_years as $month_year) { 
							$date_value = $month_year; $display_value = date('F Y', strtotime($month_year . '01'));
							echo '<li uk-filter-control="[data-date=\'' . $date_value . '\']"><a href="#">' . $display_value . '</a></li>';
						}
					echo '</ul>';
					endif; 
	
					if($past_events):
					$previous_year = null;
					echo '<hr style="background-color:#ddd; margin:25px 0;" />';
					echo '<h3 class="uk-margin-small">Past Events</h3>';
					echo '<ul id="past-events-nav" class="uk-nav uk-nav-default">';
						foreach ($past_events as $post_id) {
						    // Get the event date
						    $event_date = get_field('date', $post_id);
						    $event_year = date('Y', strtotime($event_date));
						
						    // Display the year if it's different from the previous one
						    if ($event_year !== $previous_year) {
						        echo '<li uk-filter-control="[data-year=\'' . $event_year . '\']"><a href="#">' . $event_year . '</a></li>';
						        $previous_year = $event_year;
						    }
						}
					echo '</ul>';
					endif;
					
				endif;
				?>
			</div>
		
			<div class="uk-width-expand@m">
				<?php if($events): ?>
				<div id="upcoming-events">
					<?php if(get_field('events_title')): ?>
					<h2 id="calendar" class="uk-text-center title uk-h2"><?php echo get_field('events_title'); ?></h2>
					<?php endif; ?>
				
				
					<div class="js-filter events" id="upcoming-events">
						
						<?php 
						foreach($events as $event):
							
							include(TEMPLATEPATH . '/parts/event-loop.php');
							
						endforeach; 
						?>
					</div>
				</div>
				<?php endif; ?>
				
				
				<?php if($past_events): ?>
				<div id="past-events" class="uk-margin-large-top">
					<h2 class="uk-text-center title uk-h2">Past Events</h2>
					
					<div class="js-filter">
						<?php 
						foreach($past_events as $event):
							
							include(TEMPLATEPATH . '/parts/event-loop.php');
							
						endforeach; 
						?>
					</div>
				</div>
				<?php endif; ?>
				
			</div>
		</div>
		
	</div>
</div>

<script>
const searchInput = document.getElementById('searchInput');
const eventsContainer = document.querySelectorAll('.js-filter .event');


// Add event listener to the search input field
searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase(); // Get the search term and convert to lowercase
    
    // Loop through the events and show/hide based on the search term
    for (let i = 0; i < eventsContainer.length; i++) {
        const eventText = eventsContainer[i].innerText.toLowerCase(); // Get the text content of each event and convert to lowercase
        
        // If the search term is empty or matches any part of the event text, show the event; otherwise, hide it
        if (searchTerm === '' || eventText.includes(searchTerm)) {
            eventsContainer[i].style.display = 'block';
        } else {
            eventsContainer[i].style.display = 'none';
        }
    }
});


document.addEventListener('DOMContentLoaded', function() {
    var upcomingEventsNav = document.getElementById('upcoming-events-nav');
    var pastEventsNav = document.getElementById('past-events-nav');
    var upcomingEvents = document.getElementById('upcoming-events');
    var pastEvents = document.getElementById('past-events');
    var viewAll = document.getElementById('view-all-btn');
    
    // Add click event listener to upcoming-events-nav links
    upcomingEventsNav.addEventListener('click', function(event) {
        event.preventDefault();
        showEvents('upcoming-events');
    });
    
    // Add click event listener to past-events-nav links
    pastEventsNav.addEventListener('click', function(event) {
        event.preventDefault();
        showEvents('past-events');
    });
    
    viewAll.addEventListener('click', function(event) {
        event.preventDefault();
        showEvents('all');
    });
    
    function showEvents(target) {
        // Hide all events initially
        upcomingEvents.style.display = 'none';
        pastEvents.style.display = 'none';
        
        // Show events based on target
        if (target === 'upcoming-events') {
            upcomingEvents.style.display = 'block';
            console
        } else if (target === 'past-events') {
            pastEvents.style.display = 'block';
        } else if (target === 'all') {
            upcomingEvents.style.display = 'block';
            pastEvents.style.display = 'block';
        }
    }
});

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