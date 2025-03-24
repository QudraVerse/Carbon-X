{{-- Index File --}}

{{-- Determine which style to use --}}
@php
$style = $style ?? ''; // Default to empty string if style is not provided
$viewName = "frontend.shortcodes.double_screen.style.$style";
@endphp

{{-- Render the corresponding view --}}
@includeIf($viewName, [

'title_1' => $title_1 = $title_1 ?? "",

'description_1' => $description_1= $description_1 ?? "",

'button_1' => $button_1 = $button_1 ?? "",

'title_2' => $title_2 = $title_2 ?? "",

'description_2' => $description_2 = $description_2 ?? "",

'button_2' => $button_2 = $button_2 ?? "",

'node_title_1' => $node_title_1= $node_title_1 ?? "",

'node_description_1' => $node_description_1= $node_description_1 ?? "",

'node_title_2' => $node_title_2= $node_title_2 ?? "",

'node_description_2' => $node_description_2= $node_description_2 ?? "",

'node_title_3' => $node_title_3= $node_title_3 ?? "",

'node_description_3' => $node_description_3= $node_description_3 ?? "",

'node_title_4' => $node_title_4 = $node_title_4 ?? "",

'node_description_4' => $node_description_4 = $node_description_4 ?? "",


'check_title_1' => $check_title_1 = $check_title_1 ?? "",
'check_title_2' => $check_title_2 = $check_title_2 ?? "",
'check_title_3' => $check_title_3 = $check_title_3 ?? "",
'tag' => $tag = $tag ?? "",
])