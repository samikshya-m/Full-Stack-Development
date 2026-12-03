<?php

function formatDuration($weeks){
	return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($modules, $level){
	return array_filter(
		$modules, fn($module) => $module["category"]["Level"] === $level);
}

function getCourseSummaries($modules){
	return array_map(
		fn($module) => $module["title"] . " (" . $module["category"]["Length"] . " weeks)", $modules);

}

function getTotalWeeks($modules){
	return array_reduce(
		$modules, fn($total, $module) => $total + (int)$module["category"]["Length"], 0);
}

?>