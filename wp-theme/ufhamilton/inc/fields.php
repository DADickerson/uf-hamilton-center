<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Promoting Scholarship and Shaping Leaders for a F…' ),
				dd_f( 'text', 'heading_2', 'Heading 2', 'Join our Quest for Truth' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'link', 'link', 'Link', 'Explore Curriculum' ),
				) ),
			) ),
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'heading', 'Heading', 'Our Mission' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'content_2' => array( 'label' => 'Content 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Courses for Every Student' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'cards' => array( 'label' => 'Cards', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'element_id', 'Element Id', 'card0' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: #card0; cls: active' ),
				dd_f( 'text', 'text', 'Text', 'Card Title' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text', 'Text', 'Card Title' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Card Title' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: .mcard0; animation: uk-animation-fade' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'mcard0 uk-background-muted uk-padding-small' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Card Title' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
		) ),
		'featured_events' => array( 'label' => 'Featured Events', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Featured Events' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text', 'Text', 'Month 00, 2025' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Hours coming soon' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Event Title' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'Speaker: Speaker' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'Location: Location' ),
			dd_f( 'wysiwyg', 'text_5', 'Text 5' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text_6', 'Text 6', 'Event Details' ),
			dd_f( 'link', 'link', 'Link', 'View More' ),
		) ),
		'news' => array( 'label' => 'News', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'News' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'post uk-width-2-3@m' ),
				dd_f( 'attr', 'width', 'Width', '720' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'attr', 'css_class', 'Css Class', 'date' ),
					dd_f( 'text', 'text', 'Text', 'Month 00, 2025' ),
				) ),
				dd_f( 'text', 'link_url', 'Link Url' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'post uk-width-1-3@m' ),
				dd_f( 'attr', 'width', 'Width', '300' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'attr', 'css_class', 'Css Class', 'date' ),
					dd_f( 'text', 'text', 'Text', 'Month 00, 2025' ),
				) ),
				dd_f( 'text', 'link_url', 'Link Url' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'More News' ),
		) ),
		'content_3' => array( 'label' => 'Content 3', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Meet Our Faculty' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'call_to_action' => array( 'label' => 'Call To Action', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Call to Action Headline' ),
			dd_f( 'textarea', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
			dd_f( 'link', 'link', 'Link', 'Explore Courses' ),
		) ),
		'page_title' => array( 'label' => 'Page Title', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Page Not Found' ),
		) ),
		'sorry' => array( 'label' => 'Sorry', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Sorry!' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'header' => array( 'label' => 'Header', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Curriculum' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Courses' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'link', 'link', 'Link', 'People' ),
			) ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		) ),
		'hero_2' => array( 'label' => 'Hero 2', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Courses' ),
				dd_f( 'text', 'heading_2', 'Heading 2', 'Courses Subtitle' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'courses' => array( 'label' => 'Courses', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Fall 2025 Courses' ),
			dd_f( 'repeater', 'rows', 'Rows', array(
				dd_f( 'text', 'column', 'Column', 'Course ID' ),
				dd_f( 'text', 'column_2', 'Column 2', 'Course Title' ),
				dd_f( 'text', 'column_3', 'Column 3', 'Class #' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'column', 'Column', 'Instructor' ),
				) ),
				dd_f( 'text', 'column_4', 'Column 4', 'Time' ),
			) ),
			dd_f( 'repeater', 'rows_2', 'Rows 2', array(
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'cell', 'Cell', 'TBD' ),
				) ),
				dd_f( 'link', 'link', 'Link', 'Instructor' ),
				dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
					dd_f( 'text', 'cell', 'Cell', 'TBD' ),
				) ),
			) ),
		) ),
		'header_2' => array( 'label' => 'Header 2', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Curriculum' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Courses' ),
			) ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		) ),
		'cards_2' => array( 'label' => 'Cards 2', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'element_id', 'Element Id', 'card0' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: #card0; cls: active' ),
				dd_f( 'text', 'text', 'Text', 'Intellectual Foundations' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'element_id', 'Element Id', 'card2' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: #card2; cls: active' ),
				dd_f( 'text', 'text', 'Text', 'Historical & Theoretical' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'element_id', 'Element Id', 'card4' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: #card4; cls: active' ),
				dd_f( 'text', 'text', 'Text', 'Chronological Seminars' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Intellectual Foundations' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: .mcard0; animation: uk-animation-fade' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'mcard0 uk-background-muted uk-padding-small' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_5', 'Items 5', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Historical & Theoretical' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: .mcard2; animation: uk-animation-fade' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'mcard2 uk-background-muted uk-padding-small' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_6', 'Items 6', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Chronological Seminars' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_toggle', 'Uk Toggle', 'target: .mcard4; animation: uk-animation-fade' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'mcard4 uk-background-muted uk-padding-small' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
		) ),
		'faq' => array( 'label' => 'Faq', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Frequently Asked Questions' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Question 1?' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'event' => array( 'label' => 'Event', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Event Title' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Date: September 14, 2023' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'Time: Hours coming soon' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'Speaker: Speaker' ),
			dd_f( 'textarea', 'text_5', 'Text 5', 'Location: Location' ),
			dd_f( 'wysiwyg', 'text_6', 'Text 6' ),
		) ),
		'events' => array( 'label' => 'Events', 'fields' => array(
			dd_f( 'link', 'link', 'Link', 'View All Events' ),
			dd_f( 'text', 'heading', 'Heading', 'Events by Year' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'uk_filter_control', 'Uk Filter Control', '[data-year=\'2025\']' ),
				dd_f( 'link', 'link', 'Link', '2025' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', '2023' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Events' ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'attr', 'data_year', 'Data Year', '2023' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'September 14, 2023' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Hours coming soon' ),
				dd_f( 'text', 'heading', 'Heading', 'Event Title' ),
				dd_f( 'textarea', 'text_3', 'Text 3', 'Speaker: Speaker' ),
				dd_f( 'textarea', 'text_4', 'Text 4', 'Location: Location' ),
				dd_f( 'wysiwyg', 'text_5', 'Text 5' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'text', 'text_6', 'Text 6', 'Event Details' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'attr', 'data_year', 'Data Year', '2025' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Month 00, 2025' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Hours coming soon' ),
				dd_f( 'text', 'heading', 'Heading', 'Event Title' ),
				dd_f( 'textarea', 'text_3', 'Text 3', 'Speaker: Speaker' ),
				dd_f( 'textarea', 'text_4', 'Text 4', 'Location: Location' ),
				dd_f( 'wysiwyg', 'text_5', 'Text 5' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'text', 'text_6', 'Text 6', 'Event Details' ),
			) ),
		) ),
		'news_2' => array( 'label' => 'News 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Latest News' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'post uk-width-2-3@m' ),
				dd_f( 'attr', 'width', 'Width', '720' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'attr', 'css_class', 'Css Class', 'date' ),
					dd_f( 'text', 'text', 'Text', 'Month 00, 2025' ),
				) ),
				dd_f( 'text', 'link_url', 'Link Url' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'post uk-width-1-3@m' ),
				dd_f( 'attr', 'width', 'Width', '300' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'attr', 'css_class', 'Css Class', 'date' ),
					dd_f( 'text', 'text', 'Text', 'Month 00, 2025' ),
				) ),
				dd_f( 'text', 'link_url', 'Link Url' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'attr', 'css_class', 'Css Class', 'date' ),
					dd_f( 'text', 'text', 'Text', 'Month 00, 2025' ),
				) ),
				dd_f( 'text', 'link_url', 'Link Url' ),
			) ),
		) ),
		'story' => array( 'label' => 'Story', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'News Story Headline' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Month 00, 2025' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
		) ),
		'people' => array( 'label' => 'People', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Leadership' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'heading', 'Heading', 'Leadership' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'text', 'link_url', 'Link Url' ),
					dd_f( 'attr', 'aria_label', 'Aria Label', 'William Inboden' ),
					dd_f( 'link', 'link', 'Link', 'William Inboden' ),
					dd_f( 'text', 'text', 'Text', 'Professor and Director' ),
					dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
					dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
				) ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'link', 'link', 'Link', 'James M. Hooks' ),
				dd_f( 'text', 'text', 'Text', 'Assistant Director and Lecturer' ),
				dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
				dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'heading', 'Heading', 'Faculty' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'link', 'link', 'Link', 'Jeffrey R. Collins' ),
				dd_f( 'text', 'text', 'Text', 'Professor' ),
				dd_f( 'link', 'link_2', 'Link 2', 'Download CV' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'text', 'link_url', 'Link Url' ),
					dd_f( 'attr', 'aria_label', 'Aria Label', 'Jill Phillips Ingram' ),
					dd_f( 'link', 'link', 'Link', 'Jill Phillips Ingram' ),
					dd_f( 'text', 'text', 'Text', 'Professor of Humanities' ),
					dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
					dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
				) ),
				dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'text', 'link_url', 'Link Url' ),
					dd_f( 'attr', 'aria_label', 'Aria Label', 'Karl Gunther' ),
					dd_f( 'link', 'link', 'Link', 'Karl Gunther' ),
					dd_f( 'text', 'text', 'Text', 'Associate Professor' ),
					dd_f( 'link', 'link_2', 'Link 2', 'Download CV' ),
				) ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'link_url_2', 'Link Url 2' ),
				dd_f( 'link', 'link_3', 'Link 3', 'Meghan V. Herwig' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Assistant Professor of Humanities' ),
				dd_f( 'link', 'link_4', 'Link 4', 'Download CV' ),
				dd_f( 'repeater', 'sub_items_3', 'Sub Items 3', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'text', 'link_url', 'Link Url' ),
					dd_f( 'attr', 'aria_label', 'Aria Label', 'Max Skjönsberg' ),
					dd_f( 'link', 'link', 'Link', 'Max Skjönsberg' ),
					dd_f( 'text', 'text', 'Text', 'Assistant Professor of Humanities' ),
					dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
					dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
				) ),
				dd_f( 'repeater', 'sub_items_4', 'Sub Items 4', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'text', 'link_url', 'Link Url' ),
					dd_f( 'attr', 'aria_label', 'Aria Label', 'Nathan J. Pinkoski' ),
					dd_f( 'link', 'link', 'Link', 'Nathan J. Pinkoski' ),
					dd_f( 'text', 'text', 'Text', 'Assistant Professor' ),
					dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
					dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'heading', 'Heading', 'Visiting Faculty' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'Carlos Augusto Casanova' ),
				dd_f( 'link', 'link', 'Link', 'Carlos Augusto Casanova' ),
				dd_f( 'text', 'text', 'Text', 'Visiting Professor' ),
				dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
				dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'link_url_2', 'Link Url 2' ),
				dd_f( 'attr', 'aria_label_2', 'Aria Label 2', 'Waller R. Newell' ),
				dd_f( 'link', 'link_4', 'Link 4', 'Waller R. Newell' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Visiting Fellow and Professor' ),
				dd_f( 'link', 'link_5', 'Link 5', 'Download CV' ),
			) ),
			dd_f( 'repeater', 'items_5', 'Items 5', array(
				dd_f( 'text', 'heading', 'Heading', 'Affiliated Faculty' ),
				dd_f( 'text', 'text', 'Text', 'Photo Coming Soon' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'link', 'link', 'Link', 'John F. Stinneford' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Edward Rood Eminent Scholar Chair, Professor of L…' ),
				dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
				dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
			) ),
			dd_f( 'repeater', 'items_6', 'Items 6', array(
				dd_f( 'text', 'heading', 'Heading', 'Staff' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'link', 'link', 'Link', 'Drayton Cullen' ),
				dd_f( 'text', 'text', 'Text', 'Title' ),
				dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
				dd_f( 'link', 'link_3', 'Link 3', 'Download CV' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'text', 'link_url', 'Link Url' ),
					dd_f( 'attr', 'aria_label', 'Aria Label', 'John Kane' ),
					dd_f( 'link', 'link', 'Link', 'John Kane' ),
					dd_f( 'text', 'text', 'Text', 'Title' ),
				) ),
			) ),
		) ),
		'profile' => array( 'label' => 'Profile', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Aaron Alexander Zubia' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Assistant Professor of Humanities' ),
			dd_f( 'link', 'link', 'Link', 'name@example.com' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Download CV' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Publications - Books' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
		) ),
		'profile_2' => array( 'label' => 'Profile 2', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Allen Porter' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Postdoctoral Fellow' ),
			dd_f( 'link', 'link', 'Link', 'name@example.com' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Download CV' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
		) ),
		'profile_3' => array( 'label' => 'Profile 3', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Ana Siljak' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Title' ),
			dd_f( 'link', 'link', 'Link', 'Download CV' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Publications - Books' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'image', 'image', 'Image' ),
			) ),
		) ),
		'profile_4' => array( 'label' => 'Profile 4', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Carlos Augusto Casanova' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Visiting Professor' ),
			dd_f( 'link', 'link', 'Link', 'name@example.com' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Download CV' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Publications - Books' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'image', 'image', 'Image' ),
			) ),
		) ),
		'profile_5' => array( 'label' => 'Profile 5', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Clay P. Greene' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Postdoctoral Fellow' ),
			dd_f( 'link', 'link', 'Link', 'Download CV' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
		) ),
		'profile_6' => array( 'label' => 'Profile 6', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'John Kane' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Title' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
		) ),
		'profile_7' => array( 'label' => 'Profile 7', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Photo Coming Soon' ),
			dd_f( 'textarea', 'heading', 'Heading', 'John F. Stinneford' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Edward Rood Eminent Scholar Chair, Professor of L…' ),
			dd_f( 'link', 'link', 'Link', 'name@example.com' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Download CV' ),
			dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
		) ),
		'profile_8' => array( 'label' => 'Profile 8', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Karl Gunther' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Associate Professor' ),
			dd_f( 'link', 'link', 'Link', 'Download CV' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Courses' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Course Title' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Publications - Books' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
		) ),
		'header_3' => array( 'label' => 'Header 3', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Curriculum' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Resources' ),
			) ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		) ),
		'resource_library' => array( 'label' => 'Resource Library', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Resource Library' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'heading', 'Heading', 'Resource Title 1' ),
				dd_f( 'link', 'link', 'Link', 'Download Document' ),
			) ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Curriculum' ),
		) ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'textarea', 'item', 'Item', 'Explore' ),
			) ),
			dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Curriculum' ),
			) ),
		) ),
		dd_f( 'wysiwyg', 'text', 'Text' ),
		dd_f( 'text', 'text_2', 'Text 2', '2026' ),
		dd_f( 'text', 'text_3', 'Text 3', 'University of Florida' ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
		) ),
	);
}
