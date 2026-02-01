<!DOCTYPE html>
<html>

<?php
include 'include/db.php';

// Debugging: show errors
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Student ID from URL, default to 87
$student_id = isset($_GET['id']) ? intval($_GET['id']) : 87;

// Select all relevant fields
$sql = "SELECT father_name, dob, gender, address, phone, religion, caste, current_school 
        FROM students 
        WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    // If no student found, set default empty values
    if (!$student) {
        echo "<p>No student found with ID $student_id</p>";
        $student = [
            'father_name' => '',
            'dob' => '',
            'gender' => '',
            'address' => '',
            'phone' => '',
            'religion' => '',
            'caste' => '',
            'current_school' => '',
        ];
    }
} else {
    echo "<p>Query failed: " . $conn->error . "</p>";
    $student = [

        'father_name' => '',
        'dob' => '',
        'gender' => '',
        'address' => '',
        'phone' => '',
        'religion' => '',
        'caste' => '',
        'current_school' => '',
    ];
}
?>

<head>
  <meta charset="UTF-8">
  <title>Exported HTML</title>
  <style type="text/css" data-styled-id="rCS1h1rqv3" data-styled-count="1">.rCS1h1rqv3 {
	position: absolute;
	width: 1px;
	height: 1px;
	left: 0;
	top: 0;
    z-index: 3000;
    --moveable-color: #4af;
    --zoom: 1;
    --zoompx: 1px;
    will-change: transform;
    outline: 1px solid transparent;
}

.card-container {
    width: 245mm;
    height: 105mm;
    overflow: hidden;
    position: relative;
    margin: 0;
    padding: 0;
}
.img {
    max-width: 100%;
    max-height: 100%;
}


.rCS1h1rqv3 .moveable-control-box {
    z-index: 0;
}
.rCS1h1rqv3 .moveable-line, .rCS1h1rqv3 .moveable-control {
    position: absolute;
	left: 0;
    top: 0;
    will-change: transform;
}
.rCS1h1rqv3 .moveable-control {
	width: 14px;
	height: 14px;
	border-radius: 50%;
	border: 2px solid #fff;
	box-sizing: border-box;
    background: #4af;
    background: var(--moveable-color);
	margin-top: -7px;
    margin-left: -7px;
    border: 2px solid #fff;
    z-index: 10;
}
.rCS1h1rqv3 .moveable-padding {
    position: absolute;
    top: 0px;
    left: 0px;
    width: 100px;
    height: 100px;
    transform-origin: 0 0;
}
.rCS1h1rqv3 .moveable-line {
	width: 1px;
    height: 1px;
    background: #4af;
    background: var(--moveable-color);
	transform-origin: 0px 50%;
}
.rCS1h1rqv3 .moveable-line.moveable-edge {
    z-index: 1;
    background: transparent;
}
.rCS1h1rqv3 .moveable-line.moveable-dashed {
    box-sizing: border-box;
    background: transparent;
}
.rCS1h1rqv3 .moveable-line.moveable-dashed.moveable-horizontal {
    border-top: 1px dashed #4af;
    border-top-color: #4af;
    border-top-color: var(--moveable-color);
}
.rCS1h1rqv3 .moveable-line.moveable-dashed.moveable-vertical {
    border-left: 1px dashed #4af;
    border-left-color: #4af;
    border-left-color: var(--moveable-color);
}
.rCS1h1rqv3 .moveable-line.moveable-vertical {
    transform: translateX(-50%);
}
.rCS1h1rqv3 .moveable-line.moveable-horizontal {
    transform: translateY(-50%);
}
.rCS1h1rqv3 .moveable-line.moveable-vertical.moveable-bold {
    width: 2px;
}
.rCS1h1rqv3 .moveable-line.moveable-horizontal.moveable-bold {
    height: 2px;
}

.rCS1h1rqv3 .moveable-control.moveable-origin {
	border-color: #f55;
	background: #fff;
	width: 12px;
	height: 12px;
	margin-top: -6px;
    margin-left: -6px;
	pointer-events: none;
}

.rCS1h1rqv3 .moveable-direction[data-rotation="0"],  .moveable-view-control-rotation0 {
	cursor:ns-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(0deg);transform-origin: 16px 16px"></path></svg>') 16 16, ns-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="15"],  .moveable-view-control-rotation15 {
	cursor:ns-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(15deg);transform-origin: 16px 16px"></path></svg>') 16 16, ns-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="30"],  .moveable-view-control-rotation30 {
	cursor:nesw-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(30deg);transform-origin: 16px 16px"></path></svg>') 16 16, nesw-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="45"],  .moveable-view-control-rotation45 {
	cursor:nesw-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(45deg);transform-origin: 16px 16px"></path></svg>') 16 16, nesw-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="60"],  .moveable-view-control-rotation60 {
	cursor:nesw-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(60deg);transform-origin: 16px 16px"></path></svg>') 16 16, nesw-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="75"],  .moveable-view-control-rotation75 {
	cursor:ew-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(75deg);transform-origin: 16px 16px"></path></svg>') 16 16, ew-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="90"],  .moveable-view-control-rotation90 {
	cursor:ew-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(90deg);transform-origin: 16px 16px"></path></svg>') 16 16, ew-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="105"],  .moveable-view-control-rotation105 {
	cursor:ew-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(105deg);transform-origin: 16px 16px"></path></svg>') 16 16, ew-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="120"],  .moveable-view-control-rotation120 {
	cursor:nwse-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(120deg);transform-origin: 16px 16px"></path></svg>') 16 16, nwse-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="135"],  .moveable-view-control-rotation135 {
	cursor:nwse-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(135deg);transform-origin: 16px 16px"></path></svg>') 16 16, nwse-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="150"],  .moveable-view-control-rotation150 {
	cursor:nwse-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(150deg);transform-origin: 16px 16px"></path></svg>') 16 16, nwse-resize;
}


.rCS1h1rqv3 .moveable-direction[data-rotation="165"],  .moveable-view-control-rotation165 {
	cursor:ns-resize;cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32px" height="32px" viewBox="0 0 32 32" ><path d="M 16,5 L 12,10 L 14.5,10 L 14.5,22 L 12,22 L 16,27 L 20,22 L 17.5,22 L 17.5,10 L 20, 10 L 16,5 Z" stroke-linejoin="round" stroke-width="1.2" fill="black" stroke="white" style="transform:rotate(165deg);transform-origin: 16px 16px"></path></svg>') 16 16, ns-resize;
}

.rCS1h1rqv3 .moveable-group {
    z-index: -1;
}
.rCS1h1rqv3 .moveable-area {
    position: absolute;
}
.rCS1h1rqv3 .moveable-area-pieces {
    position: absolute;
    top: 0;
    left: 0;
    display: none;
}
.rCS1h1rqv3 .moveable-area.moveable-avoid, .rCS1h1rqv3 .moveable-area.moveable-pass {
    pointer-events: none;
}
.rCS1h1rqv3 .moveable-area.moveable-avoid+.moveable-area-pieces {
    display: block;
}
.rCS1h1rqv3 .moveable-area-piece {
    position: absolute;
}


.rCS1h1rqv3 {
    --bounds-color: #d66;
}
.rCS1h1rqv3 .moveable-guideline {
    pointer-events: none;
    z-index: 2;
}
.rCS1h1rqv3 .moveable-guideline.moveable-bounds {
    background: #d66;
    background: var(--bounds-color);
}
.rCS1h1rqv3 .moveable-guideline-group {
    position: absolute;
    top: 0;
    left: 0;
}
.rCS1h1rqv3 .moveable-guideline-group .moveable-size-value {
    position: absolute;
    color: #f55;
    font-size: 12px;
    font-weight: bold;
}
.rCS1h1rqv3 .moveable-guideline-group.moveable-horizontal .moveable-size-value {
    transform-origin: 50% 100%;
    transform: translateX(-50%);
    left: 50%;
    bottom: 5px;
}
.rCS1h1rqv3 .moveable-guideline-group.moveable-vertical .moveable-size-value {
    transform-origin: 0% 50%;
    top: 50%;
    transform: translateY(-50%);
    left: 5px;
}
.rCS1h1rqv3 .moveable-guideline.moveable-gap {
    background: #f55;
}
.rCS1h1rqv3 .moveable-size-value.moveable-gap {
    color: #f55;
}

.rCS1h1rqv3 .moveable-edge.moveable-edgeDraggable.moveable-line {
    cursor: move;
}
.rCS1h1rqv3 .moveable-rotation {
    position: absolute;
    height: 40px;
    width: 1px;
    transform-origin: 50% 100%;
    height: calc(40px * var(--zoom));
    top: auto;
    left: 0;
    bottom: 100%;
    will-change: transform;
}
.rCS1h1rqv3 .moveable-rotation .moveable-rotation-line {
    display: block;
    width: 100%;
    height: 100%;
    transform-origin: 50% 50%;
}
.rCS1h1rqv3 .moveable-rotation .moveable-rotation-control {
    border-color: #4af;
    border-color: var(--moveable-color);
    background:#fff;
    cursor: alias;
}
 .moveable-view-rotation-dragging, .rCS1h1rqv3 .moveable-rotatable.moveable-direction.moveable-control {
    cursor: alias;
}
.rCS1h1rqv3 .moveable-around-control {
    position: absolute;
    will-change: transform;
    width: 20px;
    height: 20px;
    left: -10px;
    top: -10px;
    box-sizing: border-box;
    background: transparent;
    z-index: 8;
    cursor: alias;
    transform-origin: center center;
}
.rCS1h1rqv3 .moveable-rotatable.moveable-direction.moveable-control.moveable-move {
    cursor: move;
}
.rCS1h1rqv3 .moveable-around-control[data-direction*="n"] {
        top: -20px;
        transform-origin: center bottom;
    }
.rCS1h1rqv3 .moveable-around-control[data-direction*="w"] {
        left: -20px;
        transform-origin: right center;
    }
.rCS1h1rqv3 .moveable-around-control[data-direction*="s"] {
        top: 0px;
        transform-origin: center top;
    }
.rCS1h1rqv3 .moveable-around-control[data-direction*="e"] {
        left: 0px;
        transform-origin: left center;
    }
.rCS1h1rqv3 .moveable-around-control[data-direction*="nw"] {
        left: -20px;top: -20px;
        transform-origin: right bottom;
    }
.rCS1h1rqv3 .moveable-around-control[data-direction*="ne"] {
        left: 0px;top: -20px;
        transform-origin: left bottom;
    }
.rCS1h1rqv3 .moveable-around-control[data-direction*="sw"] {
        left: -20px;top: 0px;
        transform-origin: right top;
    }
.rCS1h1rqv3 .moveable-around-control[data-direction*="se"] {
        left: 0px;top: 0px;
        transform-origin: left top;
    }

.rCS1h1rqv3[data-able-origindraggable] .moveable-control.moveable-origin {
    pointer-events: auto;
}
.rCS1h1rqv3 .moveable-control.moveable-clip-control {
    background: #6d6;
    cursor: pointer;
}
.rCS1h1rqv3 .moveable-control.moveable-clip-control.moveable-clip-radius {
    background: #d66;
}
.rCS1h1rqv3 .moveable-line.moveable-clip-line {
    background: #6e6;
    cursor: move;
    z-index: 1;
}
.rCS1h1rqv3 .moveable-clip-area {
    position: absolute;
    top: 0;
    left: 0;
}
.rCS1h1rqv3 .moveable-clip-ellipse {
    position: absolute;
    cursor: move;
    border: 1px solid #6d6;
    border: var(--zoompx) solid #6d6;
    border-radius: 50%;
    transform-origin: 0px 0px;
}
.rCS1h1rqv3 {
    --bounds-color: #d66;
}
.rCS1h1rqv3 .moveable-guideline {
    pointer-events: none;
    z-index: 2;
}
.rCS1h1rqv3 .moveable-line.moveable-guideline.moveable-bounds {
    background: #d66;
    background: var(--bounds-color);
}
.rCS1h1rqv3 .moveable-control.moveable-border-radius {
    background: #d66;
    cursor: pointer;
    z-index: 3;
}
.rCS1h1rqv3 .moveable-control.moveable-border-radius.moveable-vertical {
    background: #d6d;
    z-index: 2;
}
.rCS1h1rqv3 .moveable-control.moveable-border-radius.moveable-virtual {
    opacity: 0.5;
    z-index: 1;
}
.rCS1h1rqv3.moveable-round-line-clickable .moveable-line.moveable-direction {
    cursor: pointer;
}</style>
<style type="text/css" data-styled-id="rCS179bs95" data-styled-count="1">
.rCS179bs95 {
    position: fixed;
    display: none;
    border: 1px solid #4af;
    background: rgba(68, 170, 255, 0.5);
    pointer-events: none;
    will-change: transform;
    z-index: 100;
}
</style>
<style type="text/css" data-rbd-always="0"> [data-rbd-drag-handle-context-id="0"] { 
          -webkit-touch-callout: none;
          -webkit-tap-highlight-color: rgba(0,0,0,0);
          touch-action: manipulation;
         } [data-rbd-droppable-context-id="0"] { overflow-anchor: none; } </style>
<style type="text/css" data-rbd-dynamic="0"> [data-rbd-drag-handle-context-id="0"] { 
      cursor: -webkit-grab;
      cursor: grab;
     }  </style>
<style data-styled="true">
.izCxYs { position: fixed; z-index: 2000000002; left: calc(50% + 175px); top: 50px; transform: translate(-50%, 0px); padding: 10px; border-radius: 10px; display: flex; align-items: center; min-width: 320px; box-sizing: border-box; max-width: 100%; background-color: rgb(9, 165, 1); color: rgb(255, 255, 255); }
.jMKZCY { flex-grow: 1; padding: 0px 24px 0px 8px; font-size: 12px; font-weight: 500; }
.IviSD { flex-shrink: 0; display: flex; }
.fbShrD { width: 16px; height: 16px; flex-shrink: 0; cursor: pointer; opacity: 0.5; display: flex; align-items: center; }
.fbShrD path { fill: rgb(255, 255, 255); }
:root { --t-fs-h1: 21pt; --t-fs-h2: 15pt; --t-fs-h3: 12pt; --t-fs-p: 11pt; --t-lh-h1: 36px; --t-lh-h2: 28px; --t-lh-h3: 22px; --t-lh-p: 26px; --t-mt-h1: 32px; --t-mt-h2: 24px; --t-mt-h3: 20px; --t-mt-p: 12px; --t-h-top-doc: 16px; --t-h-breadcrumb: 0px; --t-h-bottom-menu: 56px; --t-body-bg: #fbfcfe; --t-body-color: var(--t-neutral-900); --t-bg-editor: #f8f9fa; --t-base-color: #1f2124; --t-border-color: #cfd6dd; --t-border-light-color: #f7f8fa; --t-border-active-color: #e9eef3; --t-dark: #161720; --t-ring-primary: 0 0 0 3px #0d6efd40; --t-w-container: 800px; --t-semi-bold: 600; --t-h-sd-menu-item: 24px; --t-bg-hover: rgba(30, 90, 225, 0.1); }
@media (min-width: 1024px) {
  :root { --t-h-breadcrumb: 34px; }
}
.tnet { font-family: var(--t-font-family); font-size: 0.875rem; font-weight: 400; color: var(--t-body-color); background-color: var(--t-body-bg); text-size-adjust: 100%; }
@media (prefers-reduced-motion: no-preference) {
  .tnet { scroll-behavior: smooth; }
}
.tnet * { box-sizing: border-box; }
.tnet hr { margin: 0.5rem 0px; color: var(--t-neutral-200); border-right: 0px; border-bottom: 0px; border-left: 0px; border-image: initial; border-top: 1px solid var(--t-neutral-200); opacity: 0.8; }
.tnet h1 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 32px; }
.tnet h2 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 24px; }
.tnet h3 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 18px; }
.tnet h4 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 16px; }
.tnet h5 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 14px; }
.tnet h6 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 12px; }
.tnet h1, .tnet h2, .tnet h3, .tnet h4, .tnet h5, .tnet h6 { font-weight: 600; }
.tnet p { margin-top: 0px; margin-bottom: 0.5rem; }
.tnet abbr[title] { text-decoration: underline dotted; cursor: help; text-decoration-skip-ink: none; }
.tnet address { margin-bottom: 1rem; font-style: normal; line-height: inherit; }
.tnet ol, .tnet ul { padding-left: 2rem; }
.tnet ol, .tnet ul, .tnet dl { margin-top: 0px; margin-bottom: 1rem; }
.tnet ol ol, .tnet ul ul, .tnet ol ul, .tnet ul ol { margin-bottom: 0px; }
.tnet dt { font-weight: 500; }
.tnet dd { margin-bottom: 0.5rem; margin-left: 0px; }
.tnet blockquote { margin: 0px 0px 1rem; }
.tnet b, .tnet strong { font-weight: 700; }
.tnet small { font-size: 0.75rem; }
.tnet mark { padding: 0.25rem; color: rgb(255, 255, 255); background-color: rgb(31, 33, 36); }
.tnet sub, .tnet sup { position: relative; font-size: 0.5rem; line-height: 0; vertical-align: baseline; }
.tnet sub { bottom: -0.25em; }
.tnet sup { top: -0.5em; }
.tnet a[href] { color: var(--t-primary); text-decoration: none; }
.tnet a[href]:hover { color: var(--t-primary-700); }
.tnet a[href]:visited { color: var(--t-primary-900); }
.tnet a:not([href]):not([class]), .tnet a:not([href]):not([class]):hover { color: inherit; text-decoration: none; }
.tnet pre, .tnet code, .tnet kbd, .tnet samp { font-family: var(--t-font-family-code); }
.tnet pre { display: block; margin-top: 0px; margin-bottom: 1rem; overflow: auto; font-size: 0.875rem; color: rgb(136, 143, 154); }
.tnet pre code { font-size: 0.875rem; color: inherit; word-break: normal; }
.tnet code { font-size: 0.875rem; color: var(--t-body-color); overflow-wrap: break-word; }
a > .tnet code { color: inherit; }
.tnet figure { margin: 0px 0px 1rem; }
.tnet img, .tnet svg { vertical-align: middle; display: inline-flex !important; }
.tnet table { caption-side: bottom; border-collapse: collapse; }
.tnet caption { padding-top: 0.5rem; padding-bottom: 0.5rem; color: rgb(136, 143, 154); text-align: left; }
.tnet th { font-weight: 600; text-align: -webkit-match-parent; }
.tnet thead, .tnet tbody, .tnet tfoot, .tnet tr, .tnet td, .tnet th { border-color: inherit; border-style: solid; border-width: 0px; }
.tnet label { display: inline-block; }
.tnet :focus-visible, .tnet :focus-visible { outline: 0px; }
.tnet input:not(.template-title-input), .tnet select, .tnet optgroup, .tnet textarea { margin: 0px; font-family: inherit; font-size: inherit; line-height: inherit; }
.tnet button, .tnet select { text-transform: none; }
.tnet [role="button"] { cursor: pointer; }
.tnet select { overflow-wrap: normal; }
.tnet select:disabled { opacity: 1; }
.tnet [list]:not([type="date"]):not([type="datetime-local"]):not([type="month"]):not([type="week"]):not([type="time"])::-webkit-calendar-picker-indicator { display: none !important; }
.tnet button, .tnet [type="button"], .tnet [type="reset"], .tnet [type="submit"] { appearance: button; }
.tnet button:not(:disabled), .tnet [type="button"]:not(:disabled), .tnet [type="reset"]:not(:disabled), .tnet [type="submit"]:not(:disabled) { cursor: pointer; }
.tnet textarea { resize: vertical; }
.tnet fieldset { min-width: 0px; padding: 0px; margin: 0px; border: 0px; }
.tnet legend { float: left; width: 100%; padding: 0px; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500; line-height: inherit; }
.tnet legend + * { clear: left; }
.tnet ::-webkit-datetime-edit-fields-wrapper, .tnet ::-webkit-datetime-edit-text, .tnet ::-webkit-datetime-edit-minute, .tnet ::-webkit-datetime-edit-hour-field, .tnet ::-webkit-datetime-edit-day-field, .tnet ::-webkit-datetime-edit-month-field, .tnet ::-webkit-datetime-edit-year-field { padding: 0px; }
.tnet ::-webkit-inner-spin-button { height: auto; }
.tnet [type="search"] { appearance: textfield; outline-offset: -2px; }
.tnet ::-webkit-search-decoration { appearance: none; }
.tnet ::-webkit-color-swatch-wrapper { padding: 0px; }
.tnet ::file-selector-button { font: inherit; appearance: button; }
.tnet output { display: inline-block; }
.tnet iframe { border: 0px; }
.tnet summary { display: list-item; cursor: pointer; }
.tnet progress { vertical-align: baseline; }
.tnet [hidden] { display: none !important; }
.right-0 { right: 0px; }
@media (min-width: 640px) {
  .sm_right-0 { right: 0px; }
}
@media (min-width: 768px) {
  .md_right-0 { right: 0px; }
}
@media (min-width: 1024px) {
  .lg_right-0 { right: 0px; }
}
@media (min-width: 1280px) {
  .xl_right-0 { right: 0px; }
}
@media (min-width: 1536px) {
  .xxl_right-0 { right: 0px; }
}
.right-1 { right: 1rem; }
@media (min-width: 640px) {
  .sm_right-1 { right: 1rem; }
}
@media (min-width: 768px) {
  .md_right-1 { right: 1rem; }
}
@media (min-width: 1024px) {
  .lg_right-1 { right: 1rem; }
}
@media (min-width: 1280px) {
  .xl_right-1 { right: 1rem; }
}
@media (min-width: 1536px) {
  .xxl_right-1 { right: 1rem; }
}
.d-auto { }
@media (min-width: 640px) {
  .sm_d-auto { }
}
@media (min-width: 768px) {
  .md_d-auto { }
}
@media (min-width: 1024px) {
  .lg_d-auto { }
}
@media (min-width: 1280px) {
  .xl_d-auto { }
}
@media (min-width: 1536px) {
  .xxl_d-auto { }
}
.d-none { display: none !important; }
@media (min-width: 640px) {
  .sm_d-none { display: none !important; }
}
@media (min-width: 768px) {
  .md_d-none { display: none !important; }
}
@media (min-width: 1024px) {
  .lg_d-none { display: none !important; }
}
@media (min-width: 1280px) {
  .xl_d-none { display: none !important; }
}
@media (min-width: 1536px) {
  .xxl_d-none { display: none !important; }
}
.d-block { display: block !important; }
@media (min-width: 640px) {
  .sm_d-block { display: block !important; }
}
@media (min-width: 768px) {
  .md_d-block { display: block !important; }
}
@media (min-width: 1024px) {
  .lg_d-block { display: block !important; }
}
@media (min-width: 1280px) {
  .xl_d-block { display: block !important; }
}
@media (min-width: 1536px) {
  .xxl_d-block { display: block !important; }
}
.d-inline { display: inline !important; }
@media (min-width: 640px) {
  .sm_d-inline { display: inline !important; }
}
@media (min-width: 768px) {
  .md_d-inline { display: inline !important; }
}
@media (min-width: 1024px) {
  .lg_d-inline { display: inline !important; }
}
@media (min-width: 1280px) {
  .xl_d-inline { display: inline !important; }
}
@media (min-width: 1536px) {
  .xxl_d-inline { display: inline !important; }
}
.d-inline-block { display: inline-block !important; }
@media (min-width: 640px) {
  .sm_d-inline-block { display: inline-block !important; }
}
@media (min-width: 768px) {
  .md_d-inline-block { display: inline-block !important; }
}
@media (min-width: 1024px) {
  .lg_d-inline-block { display: inline-block !important; }
}
@media (min-width: 1280px) {
  .xl_d-inline-block { display: inline-block !important; }
}
@media (min-width: 1536px) {
  .xxl_d-inline-block { display: inline-block !important; }
}
.d-flex { display: flex !important; }
@media (min-width: 640px) {
  .sm_d-flex { display: flex !important; }
}
@media (min-width: 768px) {
  .md_d-flex { display: flex !important; }
}
@media (min-width: 1024px) {
  .lg_d-flex { display: flex !important; }
}
@media (min-width: 1280px) {
  .xl_d-flex { display: flex !important; }
}
@media (min-width: 1536px) {
  .xxl_d-flex { display: flex !important; }
}
.w-8 { width: 2rem; }
@media (min-width: 640px) {
  .sm_w-8 { width: 2rem; }
}
@media (min-width: 768px) {
  .md_w-8 { width: 2rem; }
}
@media (min-width: 1024px) {
  .lg_w-8 { width: 2rem; }
}
@media (min-width: 1280px) {
  .xl_w-8 { width: 2rem; }
}
@media (min-width: 1536px) {
  .xxl_w-8 { width: 2rem; }
}
.w-11 { width: 2.75rem; }
@media (min-width: 640px) {
  .sm_w-11 { width: 2.75rem; }
}
@media (min-width: 768px) {
  .md_w-11 { width: 2.75rem; }
}
@media (min-width: 1024px) {
  .lg_w-11 { width: 2.75rem; }
}
@media (min-width: 1280px) {
  .xl_w-11 { width: 2.75rem; }
}
@media (min-width: 1536px) {
  .xxl_w-11 { width: 2.75rem; }
}
.w-12 { width: 3rem; }
@media (min-width: 640px) {
  .sm_w-12 { width: 3rem; }
}
@media (min-width: 768px) {
  .md_w-12 { width: 3rem; }
}
@media (min-width: 1024px) {
  .lg_w-12 { width: 3rem; }
}
@media (min-width: 1280px) {
  .xl_w-12 { width: 3rem; }
}
@media (min-width: 1536px) {
  .xxl_w-12 { width: 3rem; }
}
.w-16 { width: 4rem; }
@media (min-width: 640px) {
  .sm_w-16 { width: 4rem; }
}
@media (min-width: 768px) {
  .md_w-16 { width: 4rem; }
}
@media (min-width: 1024px) {
  .lg_w-16 { width: 4rem; }
}
@media (min-width: 1280px) {
  .xl_w-16 { width: 4rem; }
}
@media (min-width: 1536px) {
  .xxl_w-16 { width: 4rem; }
}
.w-40 { width: 10rem; }
@media (min-width: 640px) {
  .sm_w-40 { width: 10rem; }
}
@media (min-width: 768px) {
  .md_w-40 { width: 10rem; }
}
@media (min-width: 1024px) {
  .lg_w-40 { width: 10rem; }
}
@media (min-width: 1280px) {
  .xl_w-40 { width: 10rem; }
}
@media (min-width: 1536px) {
  .xxl_w-40 { width: 10rem; }
}
.w-72 { width: 18rem; }
@media (min-width: 640px) {
  .sm_w-72 { width: 18rem; }
}
@media (min-width: 768px) {
  .md_w-72 { width: 18rem; }
}
@media (min-width: 1024px) {
  .lg_w-72 { width: 18rem; }
}
@media (min-width: 1280px) {
  .xl_w-72 { width: 18rem; }
}
@media (min-width: 1536px) {
  .xxl_w-72 { width: 18rem; }
}
.w-100vw { width: 100vw; }
@media (min-width: 640px) {
  .sm_w-100vw { width: 100vw; }
}
@media (min-width: 768px) {
  .md_w-100vw { width: 100vw; }
}
@media (min-width: 1024px) {
  .lg_w-100vw { width: 100vw; }
}
@media (min-width: 1280px) {
  .xl_w-100vw { width: 100vw; }
}
@media (min-width: 1536px) {
  .xxl_w-100vw { width: 100vw; }
}
.h-8 { height: 2rem; }
@media (min-width: 640px) {
  .sm_h-8 { height: 2rem; }
}
@media (min-width: 768px) {
  .md_h-8 { height: 2rem; }
}
@media (min-width: 1024px) {
  .lg_h-8 { height: 2rem; }
}
@media (min-width: 1280px) {
  .xl_h-8 { height: 2rem; }
}
@media (min-width: 1536px) {
  .xxl_h-8 { height: 2rem; }
}
.h-11 { height: 2.75rem; }
@media (min-width: 640px) {
  .sm_h-11 { height: 2.75rem; }
}
@media (min-width: 768px) {
  .md_h-11 { height: 2.75rem; }
}
@media (min-width: 1024px) {
  .lg_h-11 { height: 2.75rem; }
}
@media (min-width: 1280px) {
  .xl_h-11 { height: 2.75rem; }
}
@media (min-width: 1536px) {
  .xxl_h-11 { height: 2.75rem; }
}
.h-12 { height: 3rem; }
@media (min-width: 640px) {
  .sm_h-12 { height: 3rem; }
}
@media (min-width: 768px) {
  .md_h-12 { height: 3rem; }
}
@media (min-width: 1024px) {
  .lg_h-12 { height: 3rem; }
}
@media (min-width: 1280px) {
  .xl_h-12 { height: 3rem; }
}
@media (min-width: 1536px) {
  .xxl_h-12 { height: 3rem; }
}
.h-16 { height: 4rem; }
@media (min-width: 640px) {
  .sm_h-16 { height: 4rem; }
}
@media (min-width: 768px) {
  .md_h-16 { height: 4rem; }
}
@media (min-width: 1024px) {
  .lg_h-16 { height: 4rem; }
}
@media (min-width: 1280px) {
  .xl_h-16 { height: 4rem; }
}
@media (min-width: 1536px) {
  .xxl_h-16 { height: 4rem; }
}
.h-40 { height: 10rem; }
@media (min-width: 640px) {
  .sm_h-40 { height: 10rem; }
}
@media (min-width: 768px) {
  .md_h-40 { height: 10rem; }
}
@media (min-width: 1024px) {
  .lg_h-40 { height: 10rem; }
}
@media (min-width: 1280px) {
  .xl_h-40 { height: 10rem; }
}
@media (min-width: 1536px) {
  .xxl_h-40 { height: 10rem; }
}
.h-72 { height: 18rem; }
@media (min-width: 640px) {
  .sm_h-72 { height: 18rem; }
}
@media (min-width: 768px) {
  .md_h-72 { height: 18rem; }
}
@media (min-width: 1024px) {
  .lg_h-72 { height: 18rem; }
}
@media (min-width: 1280px) {
  .xl_h-72 { height: 18rem; }
}
@media (min-width: 1536px) {
  .xxl_h-72 { height: 18rem; }
}
.h-100vh { height: 100vh; }
@media (min-width: 640px) {
  .sm_h-100vh { height: 100vh; }
}
@media (min-width: 768px) {
  .md_h-100vh { height: 100vh; }
}
@media (min-width: 1024px) {
  .lg_h-100vh { height: 100vh; }
}
@media (min-width: 1280px) {
  .xl_h-100vh { height: 100vh; }
}
@media (min-width: 1536px) {
  .xxl_h-100vh { height: 100vh; }
}
.m-0 { margin: 0px !important; }
@media (min-width: 640px) {
  .sm_m-0 { margin: 0px !important; }
}
@media (min-width: 768px) {
  .md_m-0 { margin: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_m-0 { margin: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_m-0 { margin: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0 { margin: 0px !important; }
}
.m-4 { margin: 1rem !important; }
@media (min-width: 640px) {
  .sm_m-4 { margin: 1rem !important; }
}
@media (min-width: 768px) {
  .md_m-4 { margin: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-4 { margin: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-4 { margin: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-4 { margin: 1rem !important; }
}
.m-0_125 { margin: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_125 { margin: 0.125rem !important; }
}
.m-0_25 { margin: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_25 { margin: 0.25rem !important; }
}
.m-0_375 { margin: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_375 { margin: 0.375rem !important; }
}
.m-0_50 { margin: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_50 { margin: 0.5rem !important; }
}
.m-0_625 { margin: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_625 { margin: 0.625rem !important; }
}
.m-0_75 { margin: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_75 { margin: 0.75rem !important; }
}
.m-1_25 { margin: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-1_25 { margin: 1.25rem !important; }
}
.m-1_50 { margin: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-1_50 { margin: 1.5rem !important; }
}
.mt-0 { margin-top: 0px !important; }
@media (min-width: 640px) {
  .sm_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 768px) {
  .md_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0 { margin-top: 0px !important; }
}
.mt-4 { margin-top: 1rem !important; }
@media (min-width: 640px) {
  .sm_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 768px) {
  .md_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-4 { margin-top: 1rem !important; }
}
.mt-0_125 { margin-top: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_125 { margin-top: 0.125rem !important; }
}
.mt-0_25 { margin-top: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_25 { margin-top: 0.25rem !important; }
}
.mt-0_375 { margin-top: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_375 { margin-top: 0.375rem !important; }
}
.mt-0_50 { margin-top: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_50 { margin-top: 0.5rem !important; }
}
.mt-0_625 { margin-top: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_625 { margin-top: 0.625rem !important; }
}
.mt-0_75 { margin-top: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_75 { margin-top: 0.75rem !important; }
}
.mt-1_25 { margin-top: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-1_25 { margin-top: 1.25rem !important; }
}
.mt-1_50 { margin-top: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-1_50 { margin-top: 1.5rem !important; }
}
.mb-0 { margin-bottom: 0px !important; }
@media (min-width: 640px) {
  .sm_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 768px) {
  .md_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0 { margin-bottom: 0px !important; }
}
.mb-4 { margin-bottom: 1rem !important; }
@media (min-width: 640px) {
  .sm_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 768px) {
  .md_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-4 { margin-bottom: 1rem !important; }
}
.mb-0_125 { margin-bottom: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_125 { margin-bottom: 0.125rem !important; }
}
.mb-0_25 { margin-bottom: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_25 { margin-bottom: 0.25rem !important; }
}
.mb-0_375 { margin-bottom: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_375 { margin-bottom: 0.375rem !important; }
}
.mb-0_50 { margin-bottom: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_50 { margin-bottom: 0.5rem !important; }
}
.mb-0_625 { margin-bottom: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_625 { margin-bottom: 0.625rem !important; }
}
.mb-0_75 { margin-bottom: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_75 { margin-bottom: 0.75rem !important; }
}
.mb-1_25 { margin-bottom: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-1_25 { margin-bottom: 1.25rem !important; }
}
.mb-1_50 { margin-bottom: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-1_50 { margin-bottom: 1.5rem !important; }
}
.ms-0 { margin-left: 0px !important; }
@media (min-width: 640px) {
  .sm_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 768px) {
  .md_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0 { margin-left: 0px !important; }
}
.ms-4 { margin-left: 1rem !important; }
@media (min-width: 640px) {
  .sm_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 768px) {
  .md_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-4 { margin-left: 1rem !important; }
}
.ms-0_125 { margin-left: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_125 { margin-left: 0.125rem !important; }
}
.ms-0_25 { margin-left: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_25 { margin-left: 0.25rem !important; }
}
.ms-0_375 { margin-left: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_375 { margin-left: 0.375rem !important; }
}
.ms-0_50 { margin-left: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_50 { margin-left: 0.5rem !important; }
}
.ms-0_625 { margin-left: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_625 { margin-left: 0.625rem !important; }
}
.ms-0_75 { margin-left: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_75 { margin-left: 0.75rem !important; }
}
.ms-1_25 { margin-left: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-1_25 { margin-left: 1.25rem !important; }
}
.ms-1_50 { margin-left: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-1_50 { margin-left: 1.5rem !important; }
}
.me-0 { margin-right: 0px !important; }
@media (min-width: 640px) {
  .sm_me-0 { margin-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_me-0 { margin-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_me-0 { margin-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_me-0 { margin-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0 { margin-right: 0px !important; }
}
.me-4 { margin-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-4 { margin-right: 1rem !important; }
}
.me-0_125 { margin-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_125 { margin-right: 0.125rem !important; }
}
.me-0_25 { margin-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_25 { margin-right: 0.25rem !important; }
}
.me-0_375 { margin-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_375 { margin-right: 0.375rem !important; }
}
.me-0_50 { margin-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_50 { margin-right: 0.5rem !important; }
}
.me-0_625 { margin-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_625 { margin-right: 0.625rem !important; }
}
.me-0_75 { margin-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_75 { margin-right: 0.75rem !important; }
}
.me-1_25 { margin-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-1_25 { margin-right: 1.25rem !important; }
}
.me-1_50 { margin-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-1_50 { margin-right: 1.5rem !important; }
}
.mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
@media (min-width: 640px) {
  .sm_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
.mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
.mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
@media (min-width: 640px) {
  .sm_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 768px) {
  .md_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
.mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
.mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
.mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
.mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
.mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
.mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
.mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
.mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
.p-0 { padding: 0px !important; }
@media (min-width: 640px) {
  .sm_p-0 { padding: 0px !important; }
}
@media (min-width: 768px) {
  .md_p-0 { padding: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_p-0 { padding: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_p-0 { padding: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0 { padding: 0px !important; }
}
.p-4 { padding: 1rem !important; }
@media (min-width: 640px) {
  .sm_p-4 { padding: 1rem !important; }
}
@media (min-width: 768px) {
  .md_p-4 { padding: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-4 { padding: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-4 { padding: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-4 { padding: 1rem !important; }
}
.p-0_125 { padding: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_125 { padding: 0.125rem !important; }
}
.p-0_25 { padding: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_25 { padding: 0.25rem !important; }
}
.p-0_375 { padding: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_375 { padding: 0.375rem !important; }
}
.p-0_50 { padding: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_50 { padding: 0.5rem !important; }
}
.p-0_625 { padding: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_625 { padding: 0.625rem !important; }
}
.p-0_75 { padding: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_75 { padding: 0.75rem !important; }
}
.p-1_25 { padding: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-1_25 { padding: 1.25rem !important; }
}
.p-1_50 { padding: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-1_50 { padding: 1.5rem !important; }
}
.pt-0 { padding-top: 0px !important; }
@media (min-width: 640px) {
  .sm_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 768px) {
  .md_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0 { padding-top: 0px !important; }
}
.pt-4 { padding-top: 1rem !important; }
@media (min-width: 640px) {
  .sm_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 768px) {
  .md_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-4 { padding-top: 1rem !important; }
}
.pt-0_125 { padding-top: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_125 { padding-top: 0.125rem !important; }
}
.pt-0_25 { padding-top: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_25 { padding-top: 0.25rem !important; }
}
.pt-0_375 { padding-top: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_375 { padding-top: 0.375rem !important; }
}
.pt-0_50 { padding-top: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_50 { padding-top: 0.5rem !important; }
}
.pt-0_625 { padding-top: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_625 { padding-top: 0.625rem !important; }
}
.pt-0_75 { padding-top: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_75 { padding-top: 0.75rem !important; }
}
.pt-1_25 { padding-top: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-1_25 { padding-top: 1.25rem !important; }
}
.pt-1_50 { padding-top: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-1_50 { padding-top: 1.5rem !important; }
}
.pb-0 { padding-bottom: 0px !important; }
@media (min-width: 640px) {
  .sm_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 768px) {
  .md_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0 { padding-bottom: 0px !important; }
}
.pb-4 { padding-bottom: 1rem !important; }
@media (min-width: 640px) {
  .sm_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 768px) {
  .md_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-4 { padding-bottom: 1rem !important; }
}
.pb-0_125 { padding-bottom: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_125 { padding-bottom: 0.125rem !important; }
}
.pb-0_25 { padding-bottom: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_25 { padding-bottom: 0.25rem !important; }
}
.pb-0_375 { padding-bottom: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_375 { padding-bottom: 0.375rem !important; }
}
.pb-0_50 { padding-bottom: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_50 { padding-bottom: 0.5rem !important; }
}
.pb-0_625 { padding-bottom: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_625 { padding-bottom: 0.625rem !important; }
}
.pb-0_75 { padding-bottom: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_75 { padding-bottom: 0.75rem !important; }
}
.pb-1_25 { padding-bottom: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-1_25 { padding-bottom: 1.25rem !important; }
}
.pb-1_50 { padding-bottom: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-1_50 { padding-bottom: 1.5rem !important; }
}
.ps-0 { padding-left: 0px !important; }
@media (min-width: 640px) {
  .sm_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 768px) {
  .md_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0 { padding-left: 0px !important; }
}
.ps-4 { padding-left: 1rem !important; }
@media (min-width: 640px) {
  .sm_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 768px) {
  .md_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-4 { padding-left: 1rem !important; }
}
.ps-0_125 { padding-left: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_125 { padding-left: 0.125rem !important; }
}
.ps-0_25 { padding-left: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_25 { padding-left: 0.25rem !important; }
}
.ps-0_375 { padding-left: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_375 { padding-left: 0.375rem !important; }
}
.ps-0_50 { padding-left: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_50 { padding-left: 0.5rem !important; }
}
.ps-0_625 { padding-left: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_625 { padding-left: 0.625rem !important; }
}
.ps-0_75 { padding-left: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_75 { padding-left: 0.75rem !important; }
}
.ps-1_25 { padding-left: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-1_25 { padding-left: 1.25rem !important; }
}
.ps-1_50 { padding-left: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-1_50 { padding-left: 1.5rem !important; }
}
.pe-0 { padding-right: 0px !important; }
@media (min-width: 640px) {
  .sm_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0 { padding-right: 0px !important; }
}
.pe-4 { padding-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-4 { padding-right: 1rem !important; }
}
.pe-0_125 { padding-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_125 { padding-right: 0.125rem !important; }
}
.pe-0_25 { padding-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_25 { padding-right: 0.25rem !important; }
}
.pe-0_375 { padding-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_375 { padding-right: 0.375rem !important; }
}
.pe-0_50 { padding-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_50 { padding-right: 0.5rem !important; }
}
.pe-0_625 { padding-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_625 { padding-right: 0.625rem !important; }
}
.pe-0_75 { padding-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_75 { padding-right: 0.75rem !important; }
}
.pe-1_25 { padding-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-1_25 { padding-right: 1.25rem !important; }
}
.pe-1_50 { padding-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-1_50 { padding-right: 1.5rem !important; }
}
.px-0 { padding-left: 0px !important; padding-right: 0px !important; }
@media (min-width: 640px) {
  .sm_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
.px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
.px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
.px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
.px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
.px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
.px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
.px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
.px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
.px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
.py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
@media (min-width: 640px) {
  .sm_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 768px) {
  .md_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
.py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
@media (min-width: 640px) {
  .sm_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 768px) {
  .md_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
.py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
.py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
.py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
.py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
.py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
.py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
.py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
.py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
.gap-0 { gap: 0px !important; }
@media (min-width: 640px) {
  .sm_gap-0 { gap: 0px !important; }
}
@media (min-width: 768px) {
  .md_gap-0 { gap: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0 { gap: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0 { gap: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0 { gap: 0px !important; }
}
.gap-4 { gap: 1rem !important; }
@media (min-width: 640px) {
  .sm_gap-4 { gap: 1rem !important; }
}
@media (min-width: 768px) {
  .md_gap-4 { gap: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-4 { gap: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-4 { gap: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-4 { gap: 1rem !important; }
}
.gap-0_125 { gap: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_125 { gap: 0.125rem !important; }
}
.gap-0_25 { gap: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_25 { gap: 0.25rem !important; }
}
.gap-0_375 { gap: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_375 { gap: 0.375rem !important; }
}
.gap-0_50 { gap: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_50 { gap: 0.5rem !important; }
}
.gap-0_625 { gap: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_625 { gap: 0.625rem !important; }
}
.gap-0_75 { gap: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_75 { gap: 0.75rem !important; }
}
.gap-1_25 { gap: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-1_25 { gap: 1.25rem !important; }
}
.gap-1_50 { gap: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-1_50 { gap: 1.5rem !important; }
}
.flex-column { flex-direction: column; }
@media (min-width: 640px) {
  .sm_flex-column { flex-direction: column; }
}
@media (min-width: 768px) {
  .md_flex-column { flex-direction: column; }
}
@media (min-width: 1024px) {
  .lg_flex-column { flex-direction: column; }
}
@media (min-width: 1280px) {
  .xl_flex-column { flex-direction: column; }
}
@media (min-width: 1536px) {
  .xxl_flex-column { flex-direction: column; }
}
.flex-column-reverse { flex-direction: column-reverse; }
@media (min-width: 640px) {
  .sm_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 768px) {
  .md_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 1024px) {
  .lg_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 1280px) {
  .xl_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 1536px) {
  .xxl_flex-column-reverse { flex-direction: column-reverse; }
}
.flex-shrink-0 { flex-shrink: 0; }
@media (min-width: 640px) {
  .sm_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 768px) {
  .md_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 1024px) {
  .lg_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 1280px) {
  .xl_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 1536px) {
  .xxl_flex-shrink-0 { flex-shrink: 0; }
}
.flex-shrink-1 { flex-shrink: 1; }
@media (min-width: 640px) {
  .sm_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 768px) {
  .md_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 1024px) {
  .lg_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 1280px) {
  .xl_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 1536px) {
  .xxl_flex-shrink-1 { flex-shrink: 1; }
}
.flex-fill { flex: 1 0 0% !important; }
@media (min-width: 640px) {
  .sm_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 768px) {
  .md_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 1024px) {
  .lg_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 1280px) {
  .xl_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 1536px) {
  .xxl_flex-fill { flex: 1 0 0% !important; }
}
.grow-1 { flex-grow: 1; }
@media (min-width: 640px) {
  .sm_grow-1 { flex-grow: 1; }
}
@media (min-width: 768px) {
  .md_grow-1 { flex-grow: 1; }
}
@media (min-width: 1024px) {
  .lg_grow-1 { flex-grow: 1; }
}
@media (min-width: 1280px) {
  .xl_grow-1 { flex-grow: 1; }
}
@media (min-width: 1536px) {
  .xxl_grow-1 { flex-grow: 1; }
}
.grow-0 { flex-grow: 0; }
@media (min-width: 640px) {
  .sm_grow-0 { flex-grow: 0; }
}
@media (min-width: 768px) {
  .md_grow-0 { flex-grow: 0; }
}
@media (min-width: 1024px) {
  .lg_grow-0 { flex-grow: 0; }
}
@media (min-width: 1280px) {
  .xl_grow-0 { flex-grow: 0; }
}
@media (min-width: 1536px) {
  .xxl_grow-0 { flex-grow: 0; }
}
.justify-content-space-between { justify-content: space-between; }
@media (min-width: 640px) {
  .sm_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 768px) {
  .md_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 1024px) {
  .lg_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 1280px) {
  .xl_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 1536px) {
  .xxl_justify-content-space-between { justify-content: space-between; }
}
.justify-content-space-around { justify-content: space-around; }
@media (min-width: 640px) {
  .sm_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 768px) {
  .md_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 1024px) {
  .lg_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 1280px) {
  .xl_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 1536px) {
  .xxl_justify-content-space-around { justify-content: space-around; }
}
.justify-content-space-evenly { justify-content: space-evenly; }
@media (min-width: 640px) {
  .sm_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 768px) {
  .md_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 1024px) {
  .lg_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 1280px) {
  .xl_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 1536px) {
  .xxl_justify-content-space-evenly { justify-content: space-evenly; }
}
.align-items-start { align-items: start; }
@media (min-width: 640px) {
  .sm_align-items-start { align-items: start; }
}
@media (min-width: 768px) {
  .md_align-items-start { align-items: start; }
}
@media (min-width: 1024px) {
  .lg_align-items-start { align-items: start; }
}
@media (min-width: 1280px) {
  .xl_align-items-start { align-items: start; }
}
@media (min-width: 1536px) {
  .xxl_align-items-start { align-items: start; }
}
.align-items-end { align-items: end; }
@media (min-width: 640px) {
  .sm_align-items-end { align-items: end; }
}
@media (min-width: 768px) {
  .md_align-items-end { align-items: end; }
}
@media (min-width: 1024px) {
  .lg_align-items-end { align-items: end; }
}
@media (min-width: 1280px) {
  .xl_align-items-end { align-items: end; }
}
@media (min-width: 1536px) {
  .xxl_align-items-end { align-items: end; }
}
.align-items-center { align-items: center; }
@media (min-width: 640px) {
  .sm_align-items-center { align-items: center; }
}
@media (min-width: 768px) {
  .md_align-items-center { align-items: center; }
}
@media (min-width: 1024px) {
  .lg_align-items-center { align-items: center; }
}
@media (min-width: 1280px) {
  .xl_align-items-center { align-items: center; }
}
@media (min-width: 1536px) {
  .xxl_align-items-center { align-items: center; }
}
.align-items-stretch { align-items: stretch; }
@media (min-width: 640px) {
  .sm_align-items-stretch { align-items: stretch; }
}
@media (min-width: 768px) {
  .md_align-items-stretch { align-items: stretch; }
}
@media (min-width: 1024px) {
  .lg_align-items-stretch { align-items: stretch; }
}
@media (min-width: 1280px) {
  .xl_align-items-stretch { align-items: stretch; }
}
@media (min-width: 1536px) {
  .xxl_align-items-stretch { align-items: stretch; }
}
.text-uppercase { text-transform: uppercase; }
@media (min-width: 640px) {
  .sm_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 768px) {
  .md_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 1024px) {
  .lg_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 1280px) {
  .xl_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 1536px) {
  .xxl_text-uppercase { text-transform: uppercase; }
}
.text-lowercase { text-transform: lowercase; }
@media (min-width: 640px) {
  .sm_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 768px) {
  .md_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 1024px) {
  .lg_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 1280px) {
  .xl_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 1536px) {
  .xxl_text-lowercase { text-transform: lowercase; }
}
.text-capitalize { text-transform: capitalize; }
@media (min-width: 640px) {
  .sm_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 768px) {
  .md_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 1024px) {
  .lg_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 1280px) {
  .xl_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 1536px) {
  .xxl_text-capitalize { text-transform: capitalize; }
}
.text-normal-case { text-transform: none; }
@media (min-width: 640px) {
  .sm_text-normal-case { text-transform: none; }
}
@media (min-width: 768px) {
  .md_text-normal-case { text-transform: none; }
}
@media (min-width: 1024px) {
  .lg_text-normal-case { text-transform: none; }
}
@media (min-width: 1280px) {
  .xl_text-normal-case { text-transform: none; }
}
@media (min-width: 1536px) {
  .xxl_text-normal-case { text-transform: none; }
}
.text-nowrap { white-space: nowrap; }
@media (min-width: 640px) {
  .sm_text-nowrap { white-space: nowrap; }
}
@media (min-width: 768px) {
  .md_text-nowrap { white-space: nowrap; }
}
@media (min-width: 1024px) {
  .lg_text-nowrap { white-space: nowrap; }
}
@media (min-width: 1280px) {
  .xl_text-nowrap { white-space: nowrap; }
}
@media (min-width: 1536px) {
  .xxl_text-nowrap { white-space: nowrap; }
}
.text-muted { color: var(--t-neutral-300); }
@media (min-width: 640px) {
  .sm_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 768px) {
  .md_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 1024px) {
  .lg_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 1280px) {
  .xl_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 1536px) {
  .xxl_text-muted { color: var(--t-neutral-300); }
}
.bg-muted { background-color: var(--t-neutral-300); }
@media (min-width: 640px) {
  .sm_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 768px) {
  .md_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 1024px) {
  .lg_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 1280px) {
  .xl_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 1536px) {
  .xxl_bg-muted { background-color: var(--t-neutral-300); }
}
.fw-400 { font-weight: 400 !important; }
@media (min-width: 640px) {
  .sm_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 768px) {
  .md_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-400 { font-weight: 400 !important; }
}
.fw-500 { font-weight: 500 !important; }
@media (min-width: 640px) {
  .sm_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 768px) {
  .md_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-500 { font-weight: 500 !important; }
}
.fw-600 { font-weight: 600 !important; }
@media (min-width: 640px) {
  .sm_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 768px) {
  .md_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-600 { font-weight: 600 !important; }
}
.fw-700 { font-weight: 700 !important; }
@media (min-width: 640px) {
  .sm_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 768px) {
  .md_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-700 { font-weight: 700 !important; }
}
.fw-semi-bold { font-weight: 600 !important; }
@media (min-width: 640px) {
  .sm_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 768px) {
  .md_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-semi-bold { font-weight: 600 !important; }
}
.fs-xs { font-size: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-xs { font-size: 0.625rem !important; }
}
.fs-sm { font-size: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-sm { font-size: 0.75rem !important; }
}
.fs-md { font-size: 0.875rem !important; }
@media (min-width: 640px) {
  .sm_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 768px) {
  .md_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-md { font-size: 0.875rem !important; }
}
.fs-lg { font-size: 1.125rem !important; }
@media (min-width: 640px) {
  .sm_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 768px) {
  .md_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-lg { font-size: 1.125rem !important; }
}
.fs-xl { font-size: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-xl { font-size: 1.25rem !important; }
}
.fs-2xl { font-size: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-2xl { font-size: 1.5rem !important; }
}
.fs-3xl { font-size: 1.875rem !important; }
@media (min-width: 640px) {
  .sm_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 768px) {
  .md_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-3xl { font-size: 1.875rem !important; }
}
.fs-4xl { font-size: 2.25rem !important; }
@media (min-width: 640px) {
  .sm_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 768px) {
  .md_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-4xl { font-size: 2.25rem !important; }
}
.fs-5xl { font-size: 3rem !important; }
@media (min-width: 640px) {
  .sm_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 768px) {
  .md_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-5xl { font-size: 3rem !important; }
}
.z-0 { z-index: 0; }
@media (min-width: 640px) {
  .sm_z-0 { z-index: 0; }
}
@media (min-width: 768px) {
  .md_z-0 { z-index: 0; }
}
@media (min-width: 1024px) {
  .lg_z-0 { z-index: 0; }
}
@media (min-width: 1280px) {
  .xl_z-0 { z-index: 0; }
}
@media (min-width: 1536px) {
  .xxl_z-0 { z-index: 0; }
}
.z-1 { z-index: 1; }
@media (min-width: 640px) {
  .sm_z-1 { z-index: 1; }
}
@media (min-width: 768px) {
  .md_z-1 { z-index: 1; }
}
@media (min-width: 1024px) {
  .lg_z-1 { z-index: 1; }
}
@media (min-width: 1280px) {
  .xl_z-1 { z-index: 1; }
}
@media (min-width: 1536px) {
  .xxl_z-1 { z-index: 1; }
}
.z-2 { z-index: 2; }
@media (min-width: 640px) {
  .sm_z-2 { z-index: 2; }
}
@media (min-width: 768px) {
  .md_z-2 { z-index: 2; }
}
@media (min-width: 1024px) {
  .lg_z-2 { z-index: 2; }
}
@media (min-width: 1280px) {
  .xl_z-2 { z-index: 2; }
}
@media (min-width: 1536px) {
  .xxl_z-2 { z-index: 2; }
}
.z-9999 { z-index: 9999; }
@media (min-width: 640px) {
  .sm_z-9999 { z-index: 9999; }
}
@media (min-width: 768px) {
  .md_z-9999 { z-index: 9999; }
}
@media (min-width: 1024px) {
  .lg_z-9999 { z-index: 9999; }
}
@media (min-width: 1280px) {
  .xl_z-9999 { z-index: 9999; }
}
@media (min-width: 1536px) {
  .xxl_z-9999 { z-index: 9999; }
}
.underline { text-decoration: underline; }
@media (min-width: 640px) {
  .sm_underline { text-decoration: underline; }
}
@media (min-width: 768px) {
  .md_underline { text-decoration: underline; }
}
@media (min-width: 1024px) {
  .lg_underline { text-decoration: underline; }
}
@media (min-width: 1280px) {
  .xl_underline { text-decoration: underline; }
}
@media (min-width: 1536px) {
  .xxl_underline { text-decoration: underline; }
}
.line-through { text-decoration: line-through; }
@media (min-width: 640px) {
  .sm_line-through { text-decoration: line-through; }
}
@media (min-width: 768px) {
  .md_line-through { text-decoration: line-through; }
}
@media (min-width: 1024px) {
  .lg_line-through { text-decoration: line-through; }
}
@media (min-width: 1280px) {
  .xl_line-through { text-decoration: line-through; }
}
@media (min-width: 1536px) {
  .xxl_line-through { text-decoration: line-through; }
}
.border-1 { border-radius: 1rem; }
@media (min-width: 640px) {
  .sm_border-1 { border-radius: 1rem; }
}
@media (min-width: 768px) {
  .md_border-1 { border-radius: 1rem; }
}
@media (min-width: 1024px) {
  .lg_border-1 { border-radius: 1rem; }
}
@media (min-width: 1280px) {
  .xl_border-1 { border-radius: 1rem; }
}
@media (min-width: 1536px) {
  .xxl_border-1 { border-radius: 1rem; }
}
.border-0_25 { border-radius: 0.25rem; }
@media (min-width: 640px) {
  .sm_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 768px) {
  .md_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 1024px) {
  .lg_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 1280px) {
  .xl_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 1536px) {
  .xxl_border-0_25 { border-radius: 0.25rem; }
}
.border-0_50 { border-radius: 0.5rem; }
@media (min-width: 640px) {
  .sm_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 768px) {
  .md_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 1024px) {
  .lg_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 1280px) {
  .xl_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 1536px) {
  .xxl_border-0_50 { border-radius: 0.5rem; }
}
.border-0_75 { border-radius: 0.75rem; }
@media (min-width: 640px) {
  .sm_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 768px) {
  .md_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 1024px) {
  .lg_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 1280px) {
  .xl_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 1536px) {
  .xxl_border-0_75 { border-radius: 0.75rem; }
}
.border { border: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border { border: 1px solid var(--t-neutral-250); }
}
.border-0 { border-width: 0px; }
@media (min-width: 640px) {
  .sm_border-0 { border-width: 0px; }
}
@media (min-width: 768px) {
  .md_border-0 { border-width: 0px; }
}
@media (min-width: 1024px) {
  .lg_border-0 { border-width: 0px; }
}
@media (min-width: 1280px) {
  .xl_border-0 { border-width: 0px; }
}
@media (min-width: 1536px) {
  .xxl_border-0 { border-width: 0px; }
}
.border-top { border-top: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-top { border-top: 1px solid var(--t-neutral-250); }
}
.border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
.border-start { border-left: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-start { border-left: 1px solid var(--t-neutral-250); }
}
.border-end { border-right: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-end { border-right: 1px solid var(--t-neutral-250); }
}
.opacity-0 { opacity: 0; }
@media (min-width: 640px) {
  .sm_opacity-0 { opacity: 0; }
}
@media (min-width: 768px) {
  .md_opacity-0 { opacity: 0; }
}
@media (min-width: 1024px) {
  .lg_opacity-0 { opacity: 0; }
}
@media (min-width: 1280px) {
  .xl_opacity-0 { opacity: 0; }
}
@media (min-width: 1536px) {
  .xxl_opacity-0 { opacity: 0; }
}
.opacity-10 { opacity: 0.1; }
@media (min-width: 640px) {
  .sm_opacity-10 { opacity: 0.1; }
}
@media (min-width: 768px) {
  .md_opacity-10 { opacity: 0.1; }
}
@media (min-width: 1024px) {
  .lg_opacity-10 { opacity: 0.1; }
}
@media (min-width: 1280px) {
  .xl_opacity-10 { opacity: 0.1; }
}
@media (min-width: 1536px) {
  .xxl_opacity-10 { opacity: 0.1; }
}
.opacity-30 { opacity: 0.3; }
@media (min-width: 640px) {
  .sm_opacity-30 { opacity: 0.3; }
}
@media (min-width: 768px) {
  .md_opacity-30 { opacity: 0.3; }
}
@media (min-width: 1024px) {
  .lg_opacity-30 { opacity: 0.3; }
}
@media (min-width: 1280px) {
  .xl_opacity-30 { opacity: 0.3; }
}
@media (min-width: 1536px) {
  .xxl_opacity-30 { opacity: 0.3; }
}
.opacity-100 { opacity: 1; }
@media (min-width: 640px) {
  .sm_opacity-100 { opacity: 1; }
}
@media (min-width: 768px) {
  .md_opacity-100 { opacity: 1; }
}
@media (min-width: 1024px) {
  .lg_opacity-100 { opacity: 1; }
}
@media (min-width: 1280px) {
  .xl_opacity-100 { opacity: 1; }
}
@media (min-width: 1536px) {
  .xxl_opacity-100 { opacity: 1; }
}
.pe-none { pointer-events: none; }
@media (min-width: 640px) {
  .sm_pe-none { pointer-events: none; }
}
@media (min-width: 768px) {
  .md_pe-none { pointer-events: none; }
}
@media (min-width: 1024px) {
  .lg_pe-none { pointer-events: none; }
}
@media (min-width: 1280px) {
  .xl_pe-none { pointer-events: none; }
}
@media (min-width: 1536px) {
  .xxl_pe-none { pointer-events: none; }
}
.pe-auto { pointer-events: auto; }
@media (min-width: 640px) {
  .sm_pe-auto { pointer-events: auto; }
}
@media (min-width: 768px) {
  .md_pe-auto { pointer-events: auto; }
}
@media (min-width: 1024px) {
  .lg_pe-auto { pointer-events: auto; }
}
@media (min-width: 1280px) {
  .xl_pe-auto { pointer-events: auto; }
}
@media (min-width: 1536px) {
  .xxl_pe-auto { pointer-events: auto; }
}
.outline-none { outline: none; }
@media (min-width: 640px) {
  .sm_outline-none { outline: none; }
}
@media (min-width: 768px) {
  .md_outline-none { outline: none; }
}
@media (min-width: 1024px) {
  .lg_outline-none { outline: none; }
}
@media (min-width: 1280px) {
  .xl_outline-none { outline: none; }
}
@media (min-width: 1536px) {
  .xxl_outline-none { outline: none; }
}
.select-none { user-select: none; }
@media (min-width: 640px) {
  .sm_select-none { user-select: none; }
}
@media (min-width: 768px) {
  .md_select-none { user-select: none; }
}
@media (min-width: 1024px) {
  .lg_select-none { user-select: none; }
}
@media (min-width: 1280px) {
  .xl_select-none { user-select: none; }
}
@media (min-width: 1536px) {
  .xxl_select-none { user-select: none; }
}
.select-text { user-select: text; }
@media (min-width: 640px) {
  .sm_select-text { user-select: text; }
}
@media (min-width: 768px) {
  .md_select-text { user-select: text; }
}
@media (min-width: 1024px) {
  .lg_select-text { user-select: text; }
}
@media (min-width: 1280px) {
  .xl_select-text { user-select: text; }
}
@media (min-width: 1536px) {
  .xxl_select-text { user-select: text; }
}
.select-all { user-select: all; }
@media (min-width: 640px) {
  .sm_select-all { user-select: all; }
}
@media (min-width: 768px) {
  .md_select-all { user-select: all; }
}
@media (min-width: 1024px) {
  .lg_select-all { user-select: all; }
}
@media (min-width: 1280px) {
  .xl_select-all { user-select: all; }
}
@media (min-width: 1536px) {
  .xxl_select-all { user-select: all; }
}
.select-auto { user-select: auto; }
@media (min-width: 640px) {
  .sm_select-auto { user-select: auto; }
}
@media (min-width: 768px) {
  .md_select-auto { user-select: auto; }
}
@media (min-width: 1024px) {
  .lg_select-auto { user-select: auto; }
}
@media (min-width: 1280px) {
  .xl_select-auto { user-select: auto; }
}
@media (min-width: 1536px) {
  .xxl_select-auto { user-select: auto; }
}
.none-none { display: none; }
@media (min-width: 640px) {
  .sm_none-none { display: none; }
}
@media (min-width: 768px) {
  .md_none-none { display: none; }
}
@media (min-width: 1024px) {
  .lg_none-none { display: none; }
}
@media (min-width: 1280px) {
  .xl_none-none { display: none; }
}
@media (min-width: 1536px) {
  .xxl_none-none { display: none; }
}
.row { --bs-gutter-x: 1.5rem; --bs-gutter-y: 0; display: flex; flex-wrap: wrap; margin-top: calc(-1 * var(--bs-gutter-y)); margin-right: calc(-0.5 * var(--bs-gutter-x)); margin-left: calc(-0.5 * var(--bs-gutter-x)); }
.row > * { flex-shrink: 0; width: 100%; max-width: 100%; padding-right: calc(var(--bs-gutter-x) * 0.5); padding-left: calc(var(--bs-gutter-x) * 0.5); margin-top: var(--bs-gutter-y); }
.g-0_25, .gx-0_25 { --bs-gutter-x: 0.25rem; }
.g-0_25, .gy-0_25 { --bs-gutter-y: 0.25rem; }
.g-0_50, .gx-0_50 { --bs-gutter-x: 0.5rem; }
.g-0_50, .gy-0_50 { --bs-gutter-y: 0.5rem; }
.g-0_75, .gx-0_75 { --bs-gutter-x: 0.75rem; }
.g-0_75, .gy-0_75 { --bs-gutter-y: 0.75rem; }
.g-1, .gx-1 { --bs-gutter-x: 1rem; }
.g-1, .gy-1 { --bs-gutter-y: 1rem; }
.col { flex: 1 0 0%; }
.col-2 { flex: 0 0 auto; width: 16.6667% !important; }
.col-3 { flex: 0 0 auto; width: 25% !important; }
.col-4 { flex: 0 0 auto; width: 33.3333% !important; }
.col-5 { flex: 0 0 auto; width: 41.6667% !important; }
.col-6 { flex: 0 0 auto; width: 50% !important; }
.col-7 { flex: 0 0 auto; width: 58.3333% !important; }
.col-8 { flex: 0 0 auto; width: 66.6667% !important; }
.col-9 { flex: 0 0 auto; width: 75% !important; }
.col-10 { flex: 0 0 auto; width: 83.3333% !important; }
.col-11 { flex: 0 0 auto; width: 91.6667% !important; }
.col-12 { flex: 0 0 auto; width: 100% !important; }
.col-auto { flex: 0 0 auto; width: auto !important; }
@media (min-width: 640px) {
  .sm_col { flex: 1 0 0%; }
  .sm_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .sm_col-3 { flex: 0 0 auto; width: 25% !important; }
  .sm_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .sm_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .sm_col-6 { flex: 0 0 auto; width: 50% !important; }
  .sm_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .sm_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .sm_col-9 { flex: 0 0 auto; width: 75% !important; }
  .sm_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .sm_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .sm_col-12 { flex: 0 0 auto; width: 100% !important; }
  .sm_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 768px) {
  .md_col { flex: 1 0 0%; }
  .md_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .md_col-3 { flex: 0 0 auto; width: 25% !important; }
  .md_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .md_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .md_col-6 { flex: 0 0 auto; width: 50% !important; }
  .md_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .md_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .md_col-9 { flex: 0 0 auto; width: 75% !important; }
  .md_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .md_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .md_col-12 { flex: 0 0 auto; width: 100% !important; }
  .md_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 1024px) {
  .lg_col { flex: 1 0 0%; }
  .lg_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .lg_col-3 { flex: 0 0 auto; width: 25% !important; }
  .lg_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .lg_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .lg_col-6 { flex: 0 0 auto; width: 50% !important; }
  .lg_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .lg_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .lg_col-9 { flex: 0 0 auto; width: 75% !important; }
  .lg_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .lg_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .lg_col-12 { flex: 0 0 auto; width: 100% !important; }
  .lg_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 1280px) {
  .xl_col { flex: 1 0 0%; }
  .xl_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .xl_col-3 { flex: 0 0 auto; width: 25% !important; }
  .xl_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .xl_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .xl_col-6 { flex: 0 0 auto; width: 50% !important; }
  .xl_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .xl_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .xl_col-9 { flex: 0 0 auto; width: 75% !important; }
  .xl_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .xl_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .xl_col-12 { flex: 0 0 auto; width: 100% !important; }
  .xl_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 1536px) {
  .xxl_col { flex: 1 0 0%; }
  .xxl_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .xxl_col-3 { flex: 0 0 auto; width: 25% !important; }
  .xxl_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .xxl_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .xxl_col-6 { flex: 0 0 auto; width: 50% !important; }
  .xxl_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .xxl_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .xxl_col-9 { flex: 0 0 auto; width: 75% !important; }
  .xxl_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .xxl_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .xxl_col-12 { flex: 0 0 auto; width: 100% !important; }
  .xxl_col-auto { flex: 0 0 auto; width: auto !important; }
}
.sticky-top { position: sticky; top: 0px; z-index: 1; }
.overflow-auto, .overflow-scroll, .scrollbar { scrollbar-width: thin; scrollbar-color: rgba(16, 20, 38, 0.3) transparent; }
.overflow-auto::-webkit-scrollbar, .overflow-scroll::-webkit-scrollbar, .scrollbar::-webkit-scrollbar { appearance: none; width: 6px; height: 6px; scrollbar-color: var(--t-neutral-500); position: absolute; display: block !important; }
.overflow-auto::-webkit-scrollbar-track, .overflow-scroll::-webkit-scrollbar-track, .scrollbar::-webkit-scrollbar-track { background-color: var(--t-neutral-100); }
.overflow-auto::-webkit-scrollbar-thumb, .overflow-scroll::-webkit-scrollbar-thumb, .scrollbar::-webkit-scrollbar-thumb { background-image: ; background-position-x: ; background-position-y: ; background-size: ; background-repeat: ; background-attachment: ; background-origin: ; border-radius: 8px; border: 1px solid transparent; background-clip: padding-box; background-color: var(--t-neutral-500); }
.overflow-auto::-webkit-scrollbar-thumb:hover, .overflow-scroll::-webkit-scrollbar-thumb:hover, .scrollbar::-webkit-scrollbar-thumb:hover { background-color: var(--t-neutral-600); }
.overflow-auto::-webkit-scrollbar-track-piece:start, .overflow-scroll::-webkit-scrollbar-track-piece:start, .scrollbar::-webkit-scrollbar-track-piece:start { background-color: var(--t-neutral-100); }
.overflow-auto::-webkit-scrollbar-track-piece:end, .overflow-scroll::-webkit-scrollbar-track-piece:end, .scrollbar::-webkit-scrollbar-track-piece:end { background-color: var(--t-neutral-100); }
.scrollbar-none { scrollbar-width: none; }
.scrollbar-none::-webkit-scrollbar { }
.ienMZV { height: 1px; width: 100%; display: flex; justify-content: center; }
.hoBsDt { border-bottom: 1px solid rgba(0, 0, 0, 0.05); height: 1px; width: 100%; }
.cFWThN #record-btn { width: 32px; height: 32px; }
.cFWThN:not(.ai-chat-page) #generate-btn { height: 32px; padding-left: 20px; padding-right: 20px; }
.cFWThN .show-record { display: flex; align-items: center; }
.cFWThN .show-record .close-audio-btn, .cFWThN .show-record .accept-audio-btn { width: 20px; height: 20px; display: flex; align-items: center; }
.cFWThN .show-record .close-audio-btn > :hover, .cFWThN .show-record .accept-audio-btn > :hover { cursor: pointer; }
.cFWThN .uploading-audio { width: 20px; height: 20px; display: flex; align-items: center; }
.cFWThN .uploading-audio .loading-label { font-size: 12px; font-style: normal; font-weight: 500; line-height: 150%; background: linear-gradient(90deg, rgb(31, 33, 36) 0%, rgb(156, 154, 154) 54.15%, rgb(31, 33, 36) 98.86%) 0% 0% / 200% text; -webkit-text-fill-color: transparent; animation: 1.5s linear 0s infinite normal none running shine; }
@keyframes shine { 
  0% { background-position: 200% center; }
  100% { background-position: 0% center; }
}
.cFWThN .disabled { pointer-events: none; opacity: 0.3; }
.cFWThN .suggestion { padding-top: 16px; }
.cFWThN .suggestion .wrapper-block { padding-top: 12px; }
.cFWThN .suggestion .suggestion-item { padding: 8px; font-size: 12px; font-weight: 500; line-height: 150%; cursor: pointer; text-align: left !important; }
.kiJhA { overflow: auto hidden; scroll-behavior: smooth; height: 42px !important; margin-bottom: -10px !important; }
.kiJhA ::-webkit-scrollbar { width: 4px !important; height: 4px !important; background-color: rgb(207, 214, 221) !important; }
.kiJhA ::-webkit-scrollbar-thumb { background-color: rgb(207, 214, 221) !important; border-radius: 4px !important; }
.kiJhA ::-webkit-scrollbar-thumb { background-color: transparent !important; }
.kiJhA:hover { scrollbar-width: thin !important; }
.ccxwzJ { display: flex; flex-direction: column; align-items: center; margin-top: auto; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
.fBTjhd { font-style: normal; font-size: 12px; font-weight: 500; line-height: 150%; background: linear-gradient(90deg, rgb(31, 33, 36), rgb(156, 154, 154) 54.15%, rgb(31, 33, 36) 98.86%) text; -webkit-text-fill-color: transparent; margin-bottom: 24px; white-space: nowrap; }
.keYyNm { display: flex; flex-direction: column; flex: 1 1 0%; height: 100vh; }
.keYyNm .gradient-bg { background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); }
.keYyNm .white-bg { background-color: rgb(255, 255, 255); }
.keYyNm .gray-bg { background-color: rgb(248, 249, 250); }
.keYyNm .border-bottom { border-bottom: 1px solid rgb(207, 214, 221); }
.keYyNm .border-top { border-top: 1px solid rgb(207, 214, 221); }
.keYyNm .wrapper { display: flex; flex-direction: column; width: 100%; height: 100%; background-color: transparent; margin-top: 24px; }
.keYyNm .primary-header { height: 56px; background-color: rgb(255, 255, 255); display: flex; align-items: center; padding: 0px 16px; gap: 8px; border-bottom: 1px solid rgb(207, 214, 221); }
.keYyNm .home-section { flex: 1 1 0%; display: flex; align-items: center; gap: 8px; max-width: 121px; }
.keYyNm .search-section { display: flex; align-items: center; height: 40px; flex-grow: 4; border-radius: 100px; background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); }
.keYyNm .name-section { flex: 0 0 250px; padding: 0px 36px 0px 16px; }
.keYyNm .input-section { height: 20px; display: flex; align-items: center; background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); }
.keYyNm .buttons-section { flex: 1 1 0%; display: flex; align-items: center; gap: 4px; }
.keYyNm .secondary-header { height: 34px; width: 100%; display: flex; align-items: center; background-color: rgb(248, 249, 250); padding-left: 16px; }
.keYyNm .primary-container { background-color: rgb(248, 249, 250); display: flex; flex: 1 1 0%; justify-content: center; }
.keYyNm .main-container { flex: 1 1 0%; display: flex; align-items: center; justify-content: center; }
.keYyNm .square-18, .keYyNm .square-24 { border-radius: 2px; background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); }
.keYyNm .square-18 { width: 18px; height: 18px; }
.keYyNm .square-24 { width: 24px; height: 24px; }
.keYyNm .rectangle-43 { flex: 1 1 0%; max-width: 43px; height: 20px; background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); }
.keYyNm .rectangle-48 { width: 48px; height: 10px; background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); }
.keYyNm .circle-32, .keYyNm .circle-69, .keYyNm .circle-119 { background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); border-radius: 100px; }
.keYyNm .circle-32 { width: 32px; height: 32px; }
.keYyNm .circle-69 { width: 69px; height: 32px; }
.keYyNm .circle-119 { width: 119px; height: 32px; }
.keYyNm .breadcrumb-placeholder { height: 18px; width: 100%; max-width: 467px; border-radius: 2px; background: linear-gradient(90deg, rgb(231, 231, 231) -100.19%, rgb(242, 242, 242) -0.1%, rgb(231, 231, 231) 100%); }
.keYyNm .toolbox { width: 80px; padding: 4px; display: flex; flex-direction: column; align-items: center; gap: 4px; }
.keYyNm .toolbox-item { display: flex; gap: 2px; flex-direction: column; width: 100%; align-items: center; justify-content: center; }
.keYyNm .wrapper { width: 300px; height: 6px; position: relative; }
.keYyNm .progress-bar { width: 100%; height: 100%; background: linear-gradient(90deg, rgb(30, 13, 255), rgb(192, 187, 255)); border-radius: 3px; position: absolute; top: 0px; animation: 5s ease-out 0s 1 normal none running animate-progress-bar; }
.keYyNm .progress-bar-shadow { width: 100%; height: 100%; background: rgb(233, 238, 243); border-radius: 12px; }
@keyframes animate-progress-bar { 
  0% { width: 0px; }
  9% { width: 60%; }
  100% { width: 100%; }
}
.eSwrqo { width: 100%; height: calc(-56px + 100vh); position: absolute; top: 0px; left: 0px; background: rgb(248, 249, 250); }
.hApcKY { display: flex; align-items: center; justify-content: space-between; flex-direction: row; gap: 8px; z-index: 10; padding: 8px 16px; background-color: rgb(255, 255, 255); width: 100%; height: 56px; max-height: 56px; flex-shrink: 0; border-bottom: 1px solid rgb(207, 214, 221); }
.hApcKY .editor-header__left-action { display: flex; align-items: center; justify-content: center; gap: 16px; }
.hApcKY .editor-header__left-action .template-name-form { display: flex; align-items: center; justify-content: center; gap: 4px; }
@media (hover: hover) {
  .hApcKY .editor-header__left-action .template-name-form:hover > svg { visibility: visible; opacity: 1; }
  .hApcKY .editor-header__left-action .template-name-form:hover .template-name-input { border-color: rgb(30, 13, 255); }
}
.hApcKY .editor-header__left-action .template-name-form > svg { visibility: hidden; opacity: 0; transition: visibility 0.3s ease-in-out, opacity 0.3s ease-in-out; }
.hApcKY .editor-header__left-action .template-name-form .template-name-input { font-weight: 500; font-size: 12px; font-family: inherit; color: rgb(0, 0, 0); line-height: 20px; outline: none; width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; border-radius: 8px; padding: 6px 12px; box-sizing: border-box; border: 1px solid transparent; transition: border-color 0.3s ease-in-out; }
.hApcKY .editor-header__left-action .template-name-form .save-status-container { flex-shrink: 0; width: 50px; }
.hApcKY .editor-header__left-action .template-name-form .save-status-container .save-status { font-size: 12px; font-weight: 500; color: rgb(156, 165, 178); text-align: left; margin: 0px; -webkit-font-smoothing: antialiased; }
.hApcKY .editor-header__left-action .template-name-form .save-status-container .save-status.saving { background: linear-gradient(90deg, rgb(31, 33, 36) 0%, rgb(156, 154, 154) 54.15%, rgb(31, 33, 36) 98.86%) 0% 0% / 200% text; -webkit-text-fill-color: transparent; animation: 1.5s linear 0s infinite normal none running shine; }
.hApcKY .editor-header__middle-action { display: block; align-items: center; justify-content: center; }
.hApcKY .editor-header__middle-action, .hApcKY .editor-header__middle-action button#form-lite-weight-btn, .hApcKY .editor-header__middle-action > div { border-radius: 100px; color: var(--t-neutral-900); }
.hApcKY .editor-header__middle-action:hover, .hApcKY .editor-header__middle-action button#form-lite-weight-btn:hover, .hApcKY .editor-header__middle-action > div:hover { background: rgb(242, 245, 253) !important; border: none !important; }
.hApcKY .editor-header__middle-action.no-hover:hover, .hApcKY .editor-header__middle-action.no-hover button#form-lite-weight-btn:hover, .hApcKY .editor-header__middle-action.no-hover > div:hover { background: none !important; }
.hApcKY .editor-header__right-action { flex: unset; min-width: 367px; display: flex; align-items: center; justify-content: end; }
.hApcKY.form-advanced-editor { justify-content: unset; }
.hApcKY.form-advanced-editor .editor-header__middle-action { display: flex; flex: 1 1 0%; }
@media (max-width: 768px) {
  .hApcKY.form-advanced-editor .editor-header__middle-action { display: block; flex: initial; }
}
.hApcKY .button-close-editor { display: flex; align-items: center; justify-content: center; padding: 8px 16px; cursor: pointer; }
.hApcKY .back-btn { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; }
.hApcKY .editor-actions .DownloadSaveSectionStyled { margin-left: auto; }
.hApcKY .editor-actions .text-muted { display: none; }
.hApcKY .editor-actions .mx-auto { margin: 0px auto; }
.hApcKY #send-btn { background: rgb(30, 13, 255) !important; }
.kCYLzw { position: fixed; top: 0px; height: 100dvh; padding-left: 0px; transition: padding-left 0.3s ease-in-out; left: var(--t-w-sidebar-mini) !important; width: calc(100vw - var(--t-w-sidebar-mini)) !important; }
.kCYLzw .breadcrumb { width: 100%; }
.kCYLzw #ai-editor-container :has(.doc-editor-wrapper) { height: calc(-78px + 100vh) !important; }
.kCYLzw #dashboard .offcanvas { --t-w-offcanvas: var(--t-w-sidebar); }
.kCYLzw .fixed-toolbar { position: absolute; top: 12px; left: 50%; transform: translateX(-50%); display: flex; height: 48px; padding: 8px 12px; align-items: center; border-radius: var(--Spacing-8, 8px); border: 1px solid var(--Neutral-300, #cfd6dd); background: rgb(255, 255, 255); gap: 6px; }
.kCYLzw .fixed-toolbar__button { display: flex; width: 28px; height: 28px; justify-content: center; align-items: center; gap: 6px; border-radius: 100%; background-color: transparent; transition: background-color 0.3s ease-in-out; cursor: pointer; }
.kCYLzw .fixed-toolbar__button:hover { background-color: var(--Neutral-100, #f4f6f9); }
.kCYLzw .fixed-toolbar .vertical-separator { height: 100%; width: 1px; background-color: rgb(222, 225, 229); }
.kCYLzw .EditorWrapperStyled { margin-top: 10px; }
.kCYLzw .selecting-form { overflow: hidden; display: flex; flex: 1 1 0%; position: relative; width: 100% !important; }
.kCYLzw .selecting-form .editor-container { padding: 0px 0px 12px; margin: 0px; }
.kCYLzw .selecting-form #main-action-group { max-width: 800px; }
@media (max-width: 479px) {
  .kCYLzw .selecting-form #main-action-group { width: 100%; }
}
@media (max-width: 479px) {
  .kCYLzw .selecting-form { width: 100%; }
}
@media (max-width: 479px) {
  .kCYLzw .selecting-form { width: 100%; }
}
.kCYLzw .DocumentEditorStyled { height: 100%; padding-top: 64px; padding-bottom: 0px; }
.kCYLzw .DocumentEditorStyled #block-based-document-editor { padding: 2px 90px 32px; }
.kCYLzw .BrandSidebarLayoutStyled { position: absolute; top: 0px; left: 0px; background: rgb(255, 255, 255); z-index: 9; }
.kCYLzw .chat-page .tiptap { margin-top: 0px !important; }
.kCYLzw .chat-page .tiptap h1 { margin-top: 32px; font-size: 21pt; line-height: 36px; font-weight: 600; }
.kCYLzw .chat-page .tiptap h2 { font-size: 15pt; line-height: 28px; font-weight: 600; }
.kCYLzw .chat-page .tiptap h3 { margin-top: 20px; font-size: 12pt; line-height: 22px; font-weight: 600; }
.kCYLzw .chat-page .tiptap h1, .kCYLzw .chat-page .tiptap h2, .kCYLzw .chat-page .tiptap h3 { margin-bottom: 0px !important; color: rgb(31, 33, 36); }
.kCYLzw .chat-page .tiptap p { font-size: 11pt; line-height: 26px; margin-top: 0.5rem; color: rgb(31, 33, 36); padding: 0px; }
.kCYLzw #dynamic-form-editor h1 { margin-top: 0px; font-size: 21pt; line-height: 36px; font-weight: 600; }
.kCYLzw #dynamic-form-editor h2 { margin-top: 0px; font-size: 15pt; line-height: 28px; font-weight: 600; }
.kCYLzw #dynamic-form-editor h3 { margin-top: 0px; font-size: 12pt; line-height: 22px; font-weight: 600; }
.kCYLzw #dynamic-form-editor h1, .kCYLzw #dynamic-form-editor h2, .kCYLzw #dynamic-form-editor h3 { margin-bottom: 0px !important; color: rgb(31, 33, 36); }
.kCYLzw #dynamic-form-editor p { font-size: 11pt; line-height: 26px; margin-top: 0.5rem; color: rgb(31, 33, 36); padding: 0px; }
.kCYLzw #dynamic-form-editor .tiptap { align-items: initial; }
@media (max-width: 768px) {
  .kCYLzw #dynamic-form-editor { overflow: auto; }
}
.kdIwKL { display: none; position: fixed; z-index: 2147483647; width: 100vw; height: 100vh; overflow: hidden; inset: 0px; background: rgb(255, 255, 255); opacity: 0.3; }
.fRklyo { display: block; position: fixed; z-index: 2147483647; width: 100vw; height: 100vh; overflow: hidden; inset: 0px; }
.cXmero { position: relative; top: calc(50% - 30px); left: calc(50% - 30px); display: inline-block; width: 60px; height: 60px; }
.eDKUfH { width: 102px; height: 100%; display: flex; justify-content: flex-end; align-items: center; cursor: pointer; gap: 4px; z-index: 1; }
.eDKUfH > svg { transform: rotate(0deg); transition: transform 0.2s ease-in-out; }
.eDKUfH > svg path { fill: rgb(31, 33, 36); }
.kAbUee { display: flex; cursor: pointer; height: 32px; width: 32px; gap: 4px; border-radius: 100px; padding: 0px; align-items: center; justify-content: center; pointer-events: auto; bottom: 8px; border: 1px solid rgb(207, 214, 221); background-color: rgb(255, 255, 255); color: rgb(31, 33, 36); }
@media (hover: hover) {
  .kAbUee:hover:not(:active):not(:focus) { color: rgb(31, 33, 36); }
}
.kAbUee:focus, .kAbUee:active { color: rgb(30, 13, 255); }
.kAbUee:disabled { pointer-events: none; cursor: not-allowed; }
.hjQjqP { display: flex; cursor: pointer; height: 32px; width: 92px; gap: 4px; border-radius: 100px; padding: 8px 16px; align-items: center; justify-content: center; pointer-events: auto; bottom: 8px; border: 1px solid rgb(207, 214, 221); background-color: rgb(255, 255, 255); color: rgb(31, 33, 36); }
@media (hover: hover) {
  .hjQjqP:hover:not(:active):not(:focus) { color: rgb(31, 33, 36); }
}
.hjQjqP:focus, .hjQjqP:active { color: rgb(30, 13, 255); }
.hjQjqP:disabled { pointer-events: none; cursor: not-allowed; }
.jIHldc { position: relative; }
.kMmziu { display: flex; gap: 8px; border-radius: 100px; cursor: pointer; background-color: rgb(255, 255, 255); color: rgb(31, 33, 36); }
@media (hover: hover) {
  .kMmziu:hover:not(:active):not(:focus) { background-color: rgb(232, 238, 252); color: rgb(31, 33, 36); }
}
.kMmziu:focus, .kMmziu:active { color: rgb(30, 13, 255); }
.cZVXzK { display: none; }
.dkJcZR { font-family: Inter, Arial, sans-serif; display: flex; flex-direction: column; align-items: center; position: absolute; bottom: 104px; left: 0px; width: 100%; }
.lauYpO { width: 100%; border-radius: 14px; display: flex; align-items: center; padding: 8px 16px; box-sizing: border-box; }
@media (max-width: 768px) {
  .lauYpO { padding: 8px 4px; border-radius: 12px; }
}
.fqSKDv { flex: 1 1 0%; overflow: hidden; padding: 0px 12px; display: flex; align-items: center; }
.fqSKDv canvas { max-width: 100%; display: block; width: 100% !important; height: 40px !important; }
@media (max-width: 700px) {
  .fqSKDv { padding: 0px 2px; }
  .fqSKDv canvas { height: 32px !important; }
}
.fzeDts { display: flex; align-items: center; gap: 4px; border: 1px solid var(--t-neutral-300); border-radius: 100px; padding: 8px; background-color: rgb(255, 255, 255); height: 32px; width: 32px; cursor: pointer; }
.cSnjVi#btn-pricing { color: rgb(31, 33, 36); font-size: 12px; font-style: normal; font-weight: 500; line-height: 150%; background-color: rgb(242, 245, 253); border: 1px solid transparent; transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out, border-color 0.3s ease-in-out; text-decoration: none; gap: 8px; padding: 8px 16px; width: max-content; }
.cSnjVi#btn-pricing svg { color: rgb(30, 13, 255); }
@media (hover: hover) {
  .cSnjVi#btn-pricing:hover { border-color: rgb(207, 214, 221); }
}
.cSnjVi#btn-pricing:focus { color: rgb(30, 13, 255); }
.geAxSd { border-radius: 100px; display: flex; align-items: center; font-size: 12px; line-height: 18px; flex-shrink: 0; gap: 4px; font-weight: 500; height: 32px; }
.geAxSd.border { border: 1px solid var(--t-neutral-300); height: 32px; width: 32px; align-items: center; justify-content: center; }
.geAxSd.border svg { width: 16px; height: 16px; }
.geAxSd.border:hover { background-color: rgba(30, 90, 225, 0.1); }
.geAxSd .search-text { color: var(--t-neutral-900); }
.geAxSd .search-trigger { padding: 0px; }
.geAxSd:hover { cursor: pointer; }
.geAxSd.active button:not(:disabled) { color: var(--t-primary-500); }
.edduXy { padding: 0px !important; }
.edduXy:hover:not(:disabled) { background-color: unset !important; }
.edduXy:hover { background-color: unset !important; }
@media (min-width: 767px) {
  .edduXy { align-items: center; }
  .edduXy svg { height: 20px; width: 20px; }
}
.clKMJi { width: 250px; }
.clKMJi.tooltip-content { white-space: normal !important; padding: 8px !important; border-radius: 8px !important; }
.clKMJi .view-plan { text-align: center; text-decoration: underline; margin-top: 8px; font-weight: 500; font-size: 12px; }
.lkIUaB .mt-1 { margin-top: 1rem; }
.lkIUaB .mt-1_5 { margin-top: 1.5rem; }
.lkIUaB .modal-header, .lkIUaB .modal-body { padding: 0px; }
.lkIUaB .modal-title { font-size: 20px; line-height: 1.5; }
.lkIUaB .modal-content { padding: 24px; border-radius: 12px; background-color: rgb(255, 255, 255); height: 90vh; }
.lkIUaB .modal-content ::-webkit-scrollbar { width: 4px; height: 4px; }
.lkIUaB .modal-content ::-webkit-scrollbar-thumb { background-color: transparent; }
.lkIUaB .modal-body { overflow: auto; }
.lkIUaB .description { font-size: 12px; font-weight: 400; line-height: 1.5; }
.lkIUaB .divider { width: 100%; border-bottom: 1px solid var(--t-neutral-300); }
.lkIUaB .modal-footer { display: flex; align-items: center; justify-content: flex-end; margin-right: -4px; border: 0px; padding: 16px 0px 0px; }
.lkIUaB .section-title { font-size: 12px; font-weight: 600; line-height: 1.5; }
@media (max-width: 1600px) {
  .lkIUaB { --container-lg: 50rem; }
}
.bVFSqX { border: 1px solid var(--t-neutral-300); border-radius: 100px; display: flex; font-size: 12px; line-height: 18px; flex-shrink: 0; gap: 4px; font-weight: 500; width: 32px; height: 32px; align-items: center; justify-content: center; }
@media (min-width: 767px) {
  .bVFSqX { height: auto; width: auto; }
  .bVFSqX:hover { cursor: pointer; background-color: rgba(30, 90, 225, 0.1); color: var(--t-neutral-900); stroke: var(--t-neutral-900) !important; }
  .bVFSqX.collapse { width: 32px; height: 32px; }
}
.bVFSqX.active { color: var(--t-primary-500) !important; }
.bVFSqX.active button { color: var(--t-primary-500); }
.bhRidx { padding: 0px; }
.dZMUih:hover:not(:disabled) { background-color: unset !important; }
.dZMUih:hover { background-color: unset !important; }
.dZMUih#brand-trigger { font-size: 12px; gap: 8px; }
.ORwfR { width: 250px; padding: 8px !important; }
.ORwfR.tooltip-content { white-space: normal !important; padding: 8px !important; border-radius: 8px !important; }
:root { --t-fs-h1: 21pt; --t-fs-h2: 15pt; --t-fs-h3: 12pt; --t-fs-p: 11pt; --t-lh-h1: 36px; --t-lh-h2: 28px; --t-lh-h3: 22px; --t-lh-p: 26px; --t-mt-h1: 32px; --t-mt-h2: 24px; --t-mt-h3: 20px; --t-mt-p: 12px; --t-h-top-doc: 16px; --t-h-breadcrumb: 0px; --t-h-bottom-menu: 56px; --t-body-bg: #fbfcfe; --t-body-color: var(--t-neutral-900); --t-bg-editor: #f8f9fa; --t-base-color: #1f2124; --t-border-color: #cfd6dd; --t-border-light-color: #f7f8fa; --t-border-active-color: #e9eef3; --t-dark: #161720; --t-ring-primary: 0 0 0 3px #0d6efd40; --t-w-container: 800px; --t-semi-bold: 600; --t-h-sd-menu-item: 24px; --t-bg-hover: rgba(30, 90, 225, 0.1); }
@media (min-width: 1024px) {
  :root { --t-h-breadcrumb: 34px; }
}
.tnet { font-family: var(--t-font-family); font-size: 0.875rem; font-weight: 400; color: var(--t-body-color); background-color: var(--t-body-bg); text-size-adjust: 100%; }
@media (prefers-reduced-motion: no-preference) {
  .tnet { scroll-behavior: smooth; }
}
.tnet * { box-sizing: border-box; }
.tnet hr { margin: 0.5rem 0px; color: var(--t-neutral-200); border-right: 0px; border-bottom: 0px; border-left: 0px; border-image: initial; border-top: 1px solid var(--t-neutral-200); opacity: 0.8; }
.tnet h1 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 32px; }
.tnet h2 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 24px; }
.tnet h3 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 18px; }
.tnet h4 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 16px; }
.tnet h5 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 14px; }
.tnet h6 { margin-top: 0px; margin-bottom: 0.75rem; font-family: var(--t-font-family); font-style: normal; font-weight: 400; line-height: 1.2; color: var(--t-body-color); font-size: 12px; }
.tnet h1, .tnet h2, .tnet h3, .tnet h4, .tnet h5, .tnet h6 { font-weight: 600; }
.tnet p { margin-top: 0px; margin-bottom: 0.5rem; }
.tnet abbr[title] { text-decoration: underline dotted; cursor: help; text-decoration-skip-ink: none; }
.tnet address { margin-bottom: 1rem; font-style: normal; line-height: inherit; }
.tnet ol, .tnet ul { padding-left: 2rem; }
.tnet ol, .tnet ul, .tnet dl { margin-top: 0px; margin-bottom: 1rem; }
.tnet ol ol, .tnet ul ul, .tnet ol ul, .tnet ul ol { margin-bottom: 0px; }
.tnet dt { font-weight: 500; }
.tnet dd { margin-bottom: 0.5rem; margin-left: 0px; }
.tnet blockquote { margin: 0px 0px 1rem; }
.tnet b, .tnet strong { font-weight: 700; }
.tnet small { font-size: 0.75rem; }
.tnet mark { padding: 0.25rem; color: rgb(255, 255, 255); background-color: rgb(31, 33, 36); }
.tnet sub, .tnet sup { position: relative; font-size: 0.5rem; line-height: 0; vertical-align: baseline; }
.tnet sub { bottom: -0.25em; }
.tnet sup { top: -0.5em; }
.tnet a[href] { color: var(--t-primary); text-decoration: none; }
.tnet a[href]:hover { color: var(--t-primary-700); }
.tnet a[href]:visited { color: var(--t-primary-900); }
.tnet a:not([href]):not([class]), .tnet a:not([href]):not([class]):hover { color: inherit; text-decoration: none; }
.tnet pre, .tnet code, .tnet kbd, .tnet samp { font-family: var(--t-font-family-code); }
.tnet pre { display: block; margin-top: 0px; margin-bottom: 1rem; overflow: auto; font-size: 0.875rem; color: rgb(136, 143, 154); }
.tnet pre code { font-size: 0.875rem; color: inherit; word-break: normal; }
.tnet code { font-size: 0.875rem; color: var(--t-body-color); overflow-wrap: break-word; }
a > .tnet code { color: inherit; }
.tnet figure { margin: 0px 0px 1rem; }
.tnet img, .tnet svg { vertical-align: middle; display: inline-flex !important; }
.tnet table { caption-side: bottom; border-collapse: collapse; }
.tnet caption { padding-top: 0.5rem; padding-bottom: 0.5rem; color: rgb(136, 143, 154); text-align: left; }
.tnet th { font-weight: 600; text-align: -webkit-match-parent; }
.tnet thead, .tnet tbody, .tnet tfoot, .tnet tr, .tnet td, .tnet th { border-color: inherit; border-style: solid; border-width: 0px; }
.tnet label { display: inline-block; }
.tnet :focus-visible, .tnet :focus-visible { outline: 0px; }
.tnet input:not(.template-title-input), .tnet select, .tnet optgroup, .tnet textarea { margin: 0px; font-family: inherit; font-size: inherit; line-height: inherit; }
.tnet button, .tnet select { text-transform: none; }
.tnet [role="button"] { cursor: pointer; }
.tnet select { overflow-wrap: normal; }
.tnet select:disabled { opacity: 1; }
.tnet [list]:not([type="date"]):not([type="datetime-local"]):not([type="month"]):not([type="week"]):not([type="time"])::-webkit-calendar-picker-indicator { display: none !important; }
.tnet button, .tnet [type="button"], .tnet [type="reset"], .tnet [type="submit"] { appearance: button; }
.tnet button:not(:disabled), .tnet [type="button"]:not(:disabled), .tnet [type="reset"]:not(:disabled), .tnet [type="submit"]:not(:disabled) { cursor: pointer; }
.tnet textarea { resize: vertical; }
.tnet fieldset { min-width: 0px; padding: 0px; margin: 0px; border: 0px; }
.tnet legend { float: left; width: 100%; padding: 0px; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500; line-height: inherit; }
.tnet legend + * { clear: left; }
.tnet ::-webkit-datetime-edit-fields-wrapper, .tnet ::-webkit-datetime-edit-text, .tnet ::-webkit-datetime-edit-minute, .tnet ::-webkit-datetime-edit-hour-field, .tnet ::-webkit-datetime-edit-day-field, .tnet ::-webkit-datetime-edit-month-field, .tnet ::-webkit-datetime-edit-year-field { padding: 0px; }
.tnet ::-webkit-inner-spin-button { height: auto; }
.tnet [type="search"] { appearance: textfield; outline-offset: -2px; }
.tnet ::-webkit-search-decoration { appearance: none; }
.tnet ::-webkit-color-swatch-wrapper { padding: 0px; }
.tnet ::file-selector-button { font: inherit; appearance: button; }
.tnet output { display: inline-block; }
.tnet iframe { border: 0px; }
.tnet summary { display: list-item; cursor: pointer; }
.tnet progress { vertical-align: baseline; }
.tnet [hidden] { display: none !important; }
.right-0 { right: 0px; }
@media (min-width: 640px) {
  .sm_right-0 { right: 0px; }
}
@media (min-width: 768px) {
  .md_right-0 { right: 0px; }
}
@media (min-width: 1024px) {
  .lg_right-0 { right: 0px; }
}
@media (min-width: 1280px) {
  .xl_right-0 { right: 0px; }
}
@media (min-width: 1536px) {
  .xxl_right-0 { right: 0px; }
}
.right-1 { right: 1rem; }
@media (min-width: 640px) {
  .sm_right-1 { right: 1rem; }
}
@media (min-width: 768px) {
  .md_right-1 { right: 1rem; }
}
@media (min-width: 1024px) {
  .lg_right-1 { right: 1rem; }
}
@media (min-width: 1280px) {
  .xl_right-1 { right: 1rem; }
}
@media (min-width: 1536px) {
  .xxl_right-1 { right: 1rem; }
}
.d-auto { }
@media (min-width: 640px) {
  .sm_d-auto { }
}
@media (min-width: 768px) {
  .md_d-auto { }
}
@media (min-width: 1024px) {
  .lg_d-auto { }
}
@media (min-width: 1280px) {
  .xl_d-auto { }
}
@media (min-width: 1536px) {
  .xxl_d-auto { }
}
.d-none { display: none !important; }
@media (min-width: 640px) {
  .sm_d-none { display: none !important; }
}
@media (min-width: 768px) {
  .md_d-none { display: none !important; }
}
@media (min-width: 1024px) {
  .lg_d-none { display: none !important; }
}
@media (min-width: 1280px) {
  .xl_d-none { display: none !important; }
}
@media (min-width: 1536px) {
  .xxl_d-none { display: none !important; }
}
.d-block { display: block !important; }
@media (min-width: 640px) {
  .sm_d-block { display: block !important; }
}
@media (min-width: 768px) {
  .md_d-block { display: block !important; }
}
@media (min-width: 1024px) {
  .lg_d-block { display: block !important; }
}
@media (min-width: 1280px) {
  .xl_d-block { display: block !important; }
}
@media (min-width: 1536px) {
  .xxl_d-block { display: block !important; }
}
.d-inline { display: inline !important; }
@media (min-width: 640px) {
  .sm_d-inline { display: inline !important; }
}
@media (min-width: 768px) {
  .md_d-inline { display: inline !important; }
}
@media (min-width: 1024px) {
  .lg_d-inline { display: inline !important; }
}
@media (min-width: 1280px) {
  .xl_d-inline { display: inline !important; }
}
@media (min-width: 1536px) {
  .xxl_d-inline { display: inline !important; }
}
.d-inline-block { display: inline-block !important; }
@media (min-width: 640px) {
  .sm_d-inline-block { display: inline-block !important; }
}
@media (min-width: 768px) {
  .md_d-inline-block { display: inline-block !important; }
}
@media (min-width: 1024px) {
  .lg_d-inline-block { display: inline-block !important; }
}
@media (min-width: 1280px) {
  .xl_d-inline-block { display: inline-block !important; }
}
@media (min-width: 1536px) {
  .xxl_d-inline-block { display: inline-block !important; }
}
.d-flex { display: flex !important; }
@media (min-width: 640px) {
  .sm_d-flex { display: flex !important; }
}
@media (min-width: 768px) {
  .md_d-flex { display: flex !important; }
}
@media (min-width: 1024px) {
  .lg_d-flex { display: flex !important; }
}
@media (min-width: 1280px) {
  .xl_d-flex { display: flex !important; }
}
@media (min-width: 1536px) {
  .xxl_d-flex { display: flex !important; }
}
.w-8 { width: 2rem; }
@media (min-width: 640px) {
  .sm_w-8 { width: 2rem; }
}
@media (min-width: 768px) {
  .md_w-8 { width: 2rem; }
}
@media (min-width: 1024px) {
  .lg_w-8 { width: 2rem; }
}
@media (min-width: 1280px) {
  .xl_w-8 { width: 2rem; }
}
@media (min-width: 1536px) {
  .xxl_w-8 { width: 2rem; }
}
.w-11 { width: 2.75rem; }
@media (min-width: 640px) {
  .sm_w-11 { width: 2.75rem; }
}
@media (min-width: 768px) {
  .md_w-11 { width: 2.75rem; }
}
@media (min-width: 1024px) {
  .lg_w-11 { width: 2.75rem; }
}
@media (min-width: 1280px) {
  .xl_w-11 { width: 2.75rem; }
}
@media (min-width: 1536px) {
  .xxl_w-11 { width: 2.75rem; }
}
.w-12 { width: 3rem; }
@media (min-width: 640px) {
  .sm_w-12 { width: 3rem; }
}
@media (min-width: 768px) {
  .md_w-12 { width: 3rem; }
}
@media (min-width: 1024px) {
  .lg_w-12 { width: 3rem; }
}
@media (min-width: 1280px) {
  .xl_w-12 { width: 3rem; }
}
@media (min-width: 1536px) {
  .xxl_w-12 { width: 3rem; }
}
.w-16 { width: 4rem; }
@media (min-width: 640px) {
  .sm_w-16 { width: 4rem; }
}
@media (min-width: 768px) {
  .md_w-16 { width: 4rem; }
}
@media (min-width: 1024px) {
  .lg_w-16 { width: 4rem; }
}
@media (min-width: 1280px) {
  .xl_w-16 { width: 4rem; }
}
@media (min-width: 1536px) {
  .xxl_w-16 { width: 4rem; }
}
.w-40 { width: 10rem; }
@media (min-width: 640px) {
  .sm_w-40 { width: 10rem; }
}
@media (min-width: 768px) {
  .md_w-40 { width: 10rem; }
}
@media (min-width: 1024px) {
  .lg_w-40 { width: 10rem; }
}
@media (min-width: 1280px) {
  .xl_w-40 { width: 10rem; }
}
@media (min-width: 1536px) {
  .xxl_w-40 { width: 10rem; }
}
.w-72 { width: 18rem; }
@media (min-width: 640px) {
  .sm_w-72 { width: 18rem; }
}
@media (min-width: 768px) {
  .md_w-72 { width: 18rem; }
}
@media (min-width: 1024px) {
  .lg_w-72 { width: 18rem; }
}
@media (min-width: 1280px) {
  .xl_w-72 { width: 18rem; }
}
@media (min-width: 1536px) {
  .xxl_w-72 { width: 18rem; }
}
.w-100vw { width: 100vw; }
@media (min-width: 640px) {
  .sm_w-100vw { width: 100vw; }
}
@media (min-width: 768px) {
  .md_w-100vw { width: 100vw; }
}
@media (min-width: 1024px) {
  .lg_w-100vw { width: 100vw; }
}
@media (min-width: 1280px) {
  .xl_w-100vw { width: 100vw; }
}
@media (min-width: 1536px) {
  .xxl_w-100vw { width: 100vw; }
}
.h-8 { height: 2rem; }
@media (min-width: 640px) {
  .sm_h-8 { height: 2rem; }
}
@media (min-width: 768px) {
  .md_h-8 { height: 2rem; }
}
@media (min-width: 1024px) {
  .lg_h-8 { height: 2rem; }
}
@media (min-width: 1280px) {
  .xl_h-8 { height: 2rem; }
}
@media (min-width: 1536px) {
  .xxl_h-8 { height: 2rem; }
}
.h-11 { height: 2.75rem; }
@media (min-width: 640px) {
  .sm_h-11 { height: 2.75rem; }
}
@media (min-width: 768px) {
  .md_h-11 { height: 2.75rem; }
}
@media (min-width: 1024px) {
  .lg_h-11 { height: 2.75rem; }
}
@media (min-width: 1280px) {
  .xl_h-11 { height: 2.75rem; }
}
@media (min-width: 1536px) {
  .xxl_h-11 { height: 2.75rem; }
}
.h-12 { height: 3rem; }
@media (min-width: 640px) {
  .sm_h-12 { height: 3rem; }
}
@media (min-width: 768px) {
  .md_h-12 { height: 3rem; }
}
@media (min-width: 1024px) {
  .lg_h-12 { height: 3rem; }
}
@media (min-width: 1280px) {
  .xl_h-12 { height: 3rem; }
}
@media (min-width: 1536px) {
  .xxl_h-12 { height: 3rem; }
}
.h-16 { height: 4rem; }
@media (min-width: 640px) {
  .sm_h-16 { height: 4rem; }
}
@media (min-width: 768px) {
  .md_h-16 { height: 4rem; }
}
@media (min-width: 1024px) {
  .lg_h-16 { height: 4rem; }
}
@media (min-width: 1280px) {
  .xl_h-16 { height: 4rem; }
}
@media (min-width: 1536px) {
  .xxl_h-16 { height: 4rem; }
}
.h-40 { height: 10rem; }
@media (min-width: 640px) {
  .sm_h-40 { height: 10rem; }
}
@media (min-width: 768px) {
  .md_h-40 { height: 10rem; }
}
@media (min-width: 1024px) {
  .lg_h-40 { height: 10rem; }
}
@media (min-width: 1280px) {
  .xl_h-40 { height: 10rem; }
}
@media (min-width: 1536px) {
  .xxl_h-40 { height: 10rem; }
}
.h-72 { height: 18rem; }
@media (min-width: 640px) {
  .sm_h-72 { height: 18rem; }
}
@media (min-width: 768px) {
  .md_h-72 { height: 18rem; }
}
@media (min-width: 1024px) {
  .lg_h-72 { height: 18rem; }
}
@media (min-width: 1280px) {
  .xl_h-72 { height: 18rem; }
}
@media (min-width: 1536px) {
  .xxl_h-72 { height: 18rem; }
}
.h-100vh { height: 100vh; }
@media (min-width: 640px) {
  .sm_h-100vh { height: 100vh; }
}
@media (min-width: 768px) {
  .md_h-100vh { height: 100vh; }
}
@media (min-width: 1024px) {
  .lg_h-100vh { height: 100vh; }
}
@media (min-width: 1280px) {
  .xl_h-100vh { height: 100vh; }
}
@media (min-width: 1536px) {
  .xxl_h-100vh { height: 100vh; }
}
.m-0 { margin: 0px !important; }
@media (min-width: 640px) {
  .sm_m-0 { margin: 0px !important; }
}
@media (min-width: 768px) {
  .md_m-0 { margin: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_m-0 { margin: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_m-0 { margin: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0 { margin: 0px !important; }
}
.m-4 { margin: 1rem !important; }
@media (min-width: 640px) {
  .sm_m-4 { margin: 1rem !important; }
}
@media (min-width: 768px) {
  .md_m-4 { margin: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-4 { margin: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-4 { margin: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-4 { margin: 1rem !important; }
}
.m-0_125 { margin: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_125 { margin: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_125 { margin: 0.125rem !important; }
}
.m-0_25 { margin: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_25 { margin: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_25 { margin: 0.25rem !important; }
}
.m-0_375 { margin: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_375 { margin: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_375 { margin: 0.375rem !important; }
}
.m-0_50 { margin: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_50 { margin: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_50 { margin: 0.5rem !important; }
}
.m-0_625 { margin: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_625 { margin: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_625 { margin: 0.625rem !important; }
}
.m-0_75 { margin: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-0_75 { margin: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-0_75 { margin: 0.75rem !important; }
}
.m-1_25 { margin: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-1_25 { margin: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-1_25 { margin: 1.25rem !important; }
}
.m-1_50 { margin: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_m-1_50 { margin: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_m-1_50 { margin: 1.5rem !important; }
}
.mt-0 { margin-top: 0px !important; }
@media (min-width: 640px) {
  .sm_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 768px) {
  .md_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0 { margin-top: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0 { margin-top: 0px !important; }
}
.mt-4 { margin-top: 1rem !important; }
@media (min-width: 640px) {
  .sm_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 768px) {
  .md_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-4 { margin-top: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-4 { margin-top: 1rem !important; }
}
.mt-0_125 { margin-top: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_125 { margin-top: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_125 { margin-top: 0.125rem !important; }
}
.mt-0_25 { margin-top: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_25 { margin-top: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_25 { margin-top: 0.25rem !important; }
}
.mt-0_375 { margin-top: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_375 { margin-top: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_375 { margin-top: 0.375rem !important; }
}
.mt-0_50 { margin-top: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_50 { margin-top: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_50 { margin-top: 0.5rem !important; }
}
.mt-0_625 { margin-top: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_625 { margin-top: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_625 { margin-top: 0.625rem !important; }
}
.mt-0_75 { margin-top: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-0_75 { margin-top: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-0_75 { margin-top: 0.75rem !important; }
}
.mt-1_25 { margin-top: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-1_25 { margin-top: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-1_25 { margin-top: 1.25rem !important; }
}
.mt-1_50 { margin-top: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mt-1_50 { margin-top: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mt-1_50 { margin-top: 1.5rem !important; }
}
.mb-0 { margin-bottom: 0px !important; }
@media (min-width: 640px) {
  .sm_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 768px) {
  .md_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0 { margin-bottom: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0 { margin-bottom: 0px !important; }
}
.mb-4 { margin-bottom: 1rem !important; }
@media (min-width: 640px) {
  .sm_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 768px) {
  .md_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-4 { margin-bottom: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-4 { margin-bottom: 1rem !important; }
}
.mb-0_125 { margin-bottom: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_125 { margin-bottom: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_125 { margin-bottom: 0.125rem !important; }
}
.mb-0_25 { margin-bottom: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_25 { margin-bottom: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_25 { margin-bottom: 0.25rem !important; }
}
.mb-0_375 { margin-bottom: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_375 { margin-bottom: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_375 { margin-bottom: 0.375rem !important; }
}
.mb-0_50 { margin-bottom: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_50 { margin-bottom: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_50 { margin-bottom: 0.5rem !important; }
}
.mb-0_625 { margin-bottom: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_625 { margin-bottom: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_625 { margin-bottom: 0.625rem !important; }
}
.mb-0_75 { margin-bottom: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-0_75 { margin-bottom: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-0_75 { margin-bottom: 0.75rem !important; }
}
.mb-1_25 { margin-bottom: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-1_25 { margin-bottom: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-1_25 { margin-bottom: 1.25rem !important; }
}
.mb-1_50 { margin-bottom: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mb-1_50 { margin-bottom: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mb-1_50 { margin-bottom: 1.5rem !important; }
}
.ms-0 { margin-left: 0px !important; }
@media (min-width: 640px) {
  .sm_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 768px) {
  .md_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0 { margin-left: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0 { margin-left: 0px !important; }
}
.ms-4 { margin-left: 1rem !important; }
@media (min-width: 640px) {
  .sm_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 768px) {
  .md_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-4 { margin-left: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-4 { margin-left: 1rem !important; }
}
.ms-0_125 { margin-left: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_125 { margin-left: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_125 { margin-left: 0.125rem !important; }
}
.ms-0_25 { margin-left: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_25 { margin-left: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_25 { margin-left: 0.25rem !important; }
}
.ms-0_375 { margin-left: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_375 { margin-left: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_375 { margin-left: 0.375rem !important; }
}
.ms-0_50 { margin-left: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_50 { margin-left: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_50 { margin-left: 0.5rem !important; }
}
.ms-0_625 { margin-left: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_625 { margin-left: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_625 { margin-left: 0.625rem !important; }
}
.ms-0_75 { margin-left: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-0_75 { margin-left: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-0_75 { margin-left: 0.75rem !important; }
}
.ms-1_25 { margin-left: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-1_25 { margin-left: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-1_25 { margin-left: 1.25rem !important; }
}
.ms-1_50 { margin-left: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ms-1_50 { margin-left: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ms-1_50 { margin-left: 1.5rem !important; }
}
.me-0 { margin-right: 0px !important; }
@media (min-width: 640px) {
  .sm_me-0 { margin-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_me-0 { margin-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_me-0 { margin-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_me-0 { margin-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0 { margin-right: 0px !important; }
}
.me-4 { margin-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-4 { margin-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-4 { margin-right: 1rem !important; }
}
.me-0_125 { margin-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_125 { margin-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_125 { margin-right: 0.125rem !important; }
}
.me-0_25 { margin-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_25 { margin-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_25 { margin-right: 0.25rem !important; }
}
.me-0_375 { margin-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_375 { margin-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_375 { margin-right: 0.375rem !important; }
}
.me-0_50 { margin-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_50 { margin-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_50 { margin-right: 0.5rem !important; }
}
.me-0_625 { margin-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_625 { margin-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_625 { margin-right: 0.625rem !important; }
}
.me-0_75 { margin-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-0_75 { margin-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-0_75 { margin-right: 0.75rem !important; }
}
.me-1_25 { margin-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-1_25 { margin-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-1_25 { margin-right: 1.25rem !important; }
}
.me-1_50 { margin-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_me-1_50 { margin-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_me-1_50 { margin-right: 1.5rem !important; }
}
.mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
@media (min-width: 640px) {
  .sm_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0 { margin-left: 0px !important; margin-right: 0px !important; }
}
.mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-4 { margin-left: 1rem !important; margin-right: 1rem !important; }
}
.mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
@media (min-width: 640px) {
  .sm_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 768px) {
  .md_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-n1 { margin-left: -1rem !important; margin-right: -1rem !important; }
}
.mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_125 { margin-left: 0.125rem !important; margin-right: 0.125rem !important; }
}
.mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_25 { margin-left: 0.25rem !important; margin-right: 0.25rem !important; }
}
.mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_375 { margin-left: 0.375rem !important; margin-right: 0.375rem !important; }
}
.mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_50 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
}
.mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_625 { margin-left: 0.625rem !important; margin-right: 0.625rem !important; }
}
.mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-0_75 { margin-left: 0.75rem !important; margin-right: 0.75rem !important; }
}
.mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-1_25 { margin-left: 1.25rem !important; margin-right: 1.25rem !important; }
}
.mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_mx-1_50 { margin-left: 1.5rem !important; margin-right: 1.5rem !important; }
}
.p-0 { padding: 0px !important; }
@media (min-width: 640px) {
  .sm_p-0 { padding: 0px !important; }
}
@media (min-width: 768px) {
  .md_p-0 { padding: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_p-0 { padding: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_p-0 { padding: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0 { padding: 0px !important; }
}
.p-4 { padding: 1rem !important; }
@media (min-width: 640px) {
  .sm_p-4 { padding: 1rem !important; }
}
@media (min-width: 768px) {
  .md_p-4 { padding: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-4 { padding: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-4 { padding: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-4 { padding: 1rem !important; }
}
.p-0_125 { padding: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_125 { padding: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_125 { padding: 0.125rem !important; }
}
.p-0_25 { padding: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_25 { padding: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_25 { padding: 0.25rem !important; }
}
.p-0_375 { padding: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_375 { padding: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_375 { padding: 0.375rem !important; }
}
.p-0_50 { padding: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_50 { padding: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_50 { padding: 0.5rem !important; }
}
.p-0_625 { padding: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_625 { padding: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_625 { padding: 0.625rem !important; }
}
.p-0_75 { padding: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-0_75 { padding: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-0_75 { padding: 0.75rem !important; }
}
.p-1_25 { padding: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-1_25 { padding: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-1_25 { padding: 1.25rem !important; }
}
.p-1_50 { padding: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_p-1_50 { padding: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_p-1_50 { padding: 1.5rem !important; }
}
.pt-0 { padding-top: 0px !important; }
@media (min-width: 640px) {
  .sm_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 768px) {
  .md_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0 { padding-top: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0 { padding-top: 0px !important; }
}
.pt-4 { padding-top: 1rem !important; }
@media (min-width: 640px) {
  .sm_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 768px) {
  .md_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-4 { padding-top: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-4 { padding-top: 1rem !important; }
}
.pt-0_125 { padding-top: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_125 { padding-top: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_125 { padding-top: 0.125rem !important; }
}
.pt-0_25 { padding-top: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_25 { padding-top: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_25 { padding-top: 0.25rem !important; }
}
.pt-0_375 { padding-top: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_375 { padding-top: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_375 { padding-top: 0.375rem !important; }
}
.pt-0_50 { padding-top: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_50 { padding-top: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_50 { padding-top: 0.5rem !important; }
}
.pt-0_625 { padding-top: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_625 { padding-top: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_625 { padding-top: 0.625rem !important; }
}
.pt-0_75 { padding-top: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-0_75 { padding-top: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-0_75 { padding-top: 0.75rem !important; }
}
.pt-1_25 { padding-top: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-1_25 { padding-top: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-1_25 { padding-top: 1.25rem !important; }
}
.pt-1_50 { padding-top: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pt-1_50 { padding-top: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pt-1_50 { padding-top: 1.5rem !important; }
}
.pb-0 { padding-bottom: 0px !important; }
@media (min-width: 640px) {
  .sm_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 768px) {
  .md_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0 { padding-bottom: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0 { padding-bottom: 0px !important; }
}
.pb-4 { padding-bottom: 1rem !important; }
@media (min-width: 640px) {
  .sm_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 768px) {
  .md_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-4 { padding-bottom: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-4 { padding-bottom: 1rem !important; }
}
.pb-0_125 { padding-bottom: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_125 { padding-bottom: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_125 { padding-bottom: 0.125rem !important; }
}
.pb-0_25 { padding-bottom: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_25 { padding-bottom: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_25 { padding-bottom: 0.25rem !important; }
}
.pb-0_375 { padding-bottom: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_375 { padding-bottom: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_375 { padding-bottom: 0.375rem !important; }
}
.pb-0_50 { padding-bottom: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_50 { padding-bottom: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_50 { padding-bottom: 0.5rem !important; }
}
.pb-0_625 { padding-bottom: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_625 { padding-bottom: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_625 { padding-bottom: 0.625rem !important; }
}
.pb-0_75 { padding-bottom: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-0_75 { padding-bottom: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-0_75 { padding-bottom: 0.75rem !important; }
}
.pb-1_25 { padding-bottom: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-1_25 { padding-bottom: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-1_25 { padding-bottom: 1.25rem !important; }
}
.pb-1_50 { padding-bottom: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pb-1_50 { padding-bottom: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pb-1_50 { padding-bottom: 1.5rem !important; }
}
.ps-0 { padding-left: 0px !important; }
@media (min-width: 640px) {
  .sm_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 768px) {
  .md_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0 { padding-left: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0 { padding-left: 0px !important; }
}
.ps-4 { padding-left: 1rem !important; }
@media (min-width: 640px) {
  .sm_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 768px) {
  .md_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-4 { padding-left: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-4 { padding-left: 1rem !important; }
}
.ps-0_125 { padding-left: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_125 { padding-left: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_125 { padding-left: 0.125rem !important; }
}
.ps-0_25 { padding-left: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_25 { padding-left: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_25 { padding-left: 0.25rem !important; }
}
.ps-0_375 { padding-left: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_375 { padding-left: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_375 { padding-left: 0.375rem !important; }
}
.ps-0_50 { padding-left: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_50 { padding-left: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_50 { padding-left: 0.5rem !important; }
}
.ps-0_625 { padding-left: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_625 { padding-left: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_625 { padding-left: 0.625rem !important; }
}
.ps-0_75 { padding-left: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-0_75 { padding-left: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-0_75 { padding-left: 0.75rem !important; }
}
.ps-1_25 { padding-left: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-1_25 { padding-left: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-1_25 { padding-left: 1.25rem !important; }
}
.ps-1_50 { padding-left: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_ps-1_50 { padding-left: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_ps-1_50 { padding-left: 1.5rem !important; }
}
.pe-0 { padding-right: 0px !important; }
@media (min-width: 640px) {
  .sm_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0 { padding-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0 { padding-right: 0px !important; }
}
.pe-4 { padding-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-4 { padding-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-4 { padding-right: 1rem !important; }
}
.pe-0_125 { padding-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_125 { padding-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_125 { padding-right: 0.125rem !important; }
}
.pe-0_25 { padding-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_25 { padding-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_25 { padding-right: 0.25rem !important; }
}
.pe-0_375 { padding-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_375 { padding-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_375 { padding-right: 0.375rem !important; }
}
.pe-0_50 { padding-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_50 { padding-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_50 { padding-right: 0.5rem !important; }
}
.pe-0_625 { padding-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_625 { padding-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_625 { padding-right: 0.625rem !important; }
}
.pe-0_75 { padding-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-0_75 { padding-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-0_75 { padding-right: 0.75rem !important; }
}
.pe-1_25 { padding-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-1_25 { padding-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-1_25 { padding-right: 1.25rem !important; }
}
.pe-1_50 { padding-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_pe-1_50 { padding-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_pe-1_50 { padding-right: 1.5rem !important; }
}
.px-0 { padding-left: 0px !important; padding-right: 0px !important; }
@media (min-width: 640px) {
  .sm_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 768px) {
  .md_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0 { padding-left: 0px !important; padding-right: 0px !important; }
}
.px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
@media (min-width: 640px) {
  .sm_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 768px) {
  .md_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
}
.px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_125 { padding-left: 0.125rem !important; padding-right: 0.125rem !important; }
}
.px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_25 { padding-left: 0.25rem !important; padding-right: 0.25rem !important; }
}
.px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_375 { padding-left: 0.375rem !important; padding-right: 0.375rem !important; }
}
.px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_50 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
}
.px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_625 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
}
.px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-0_75 { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
}
.px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-1_25 { padding-left: 1.25rem !important; padding-right: 1.25rem !important; }
}
.px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_px-1_50 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
}
.py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
@media (min-width: 640px) {
  .sm_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 768px) {
  .md_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
}
.py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
@media (min-width: 640px) {
  .sm_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 768px) {
  .md_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
}
.py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_125 { padding-top: 0.125rem !important; padding-bottom: 0.125rem !important; }
}
.py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_25 { padding-top: 0.25rem !important; padding-bottom: 0.25rem !important; }
}
.py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_375 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
.py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_50 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
}
.py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_625 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
}
.py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-0_75 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
}
.py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-1_25 { padding-top: 1.25rem !important; padding-bottom: 1.25rem !important; }
}
.py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_py-1_50 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
}
.gap-0 { gap: 0px !important; }
@media (min-width: 640px) {
  .sm_gap-0 { gap: 0px !important; }
}
@media (min-width: 768px) {
  .md_gap-0 { gap: 0px !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0 { gap: 0px !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0 { gap: 0px !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0 { gap: 0px !important; }
}
.gap-4 { gap: 1rem !important; }
@media (min-width: 640px) {
  .sm_gap-4 { gap: 1rem !important; }
}
@media (min-width: 768px) {
  .md_gap-4 { gap: 1rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-4 { gap: 1rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-4 { gap: 1rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-4 { gap: 1rem !important; }
}
.gap-0_125 { gap: 0.125rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_125 { gap: 0.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_125 { gap: 0.125rem !important; }
}
.gap-0_25 { gap: 0.25rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_25 { gap: 0.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_25 { gap: 0.25rem !important; }
}
.gap-0_375 { gap: 0.375rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_375 { gap: 0.375rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_375 { gap: 0.375rem !important; }
}
.gap-0_50 { gap: 0.5rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_50 { gap: 0.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_50 { gap: 0.5rem !important; }
}
.gap-0_625 { gap: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_625 { gap: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_625 { gap: 0.625rem !important; }
}
.gap-0_75 { gap: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-0_75 { gap: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-0_75 { gap: 0.75rem !important; }
}
.gap-1_25 { gap: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-1_25 { gap: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-1_25 { gap: 1.25rem !important; }
}
.gap-1_50 { gap: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_gap-1_50 { gap: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_gap-1_50 { gap: 1.5rem !important; }
}
.flex-column { flex-direction: column; }
@media (min-width: 640px) {
  .sm_flex-column { flex-direction: column; }
}
@media (min-width: 768px) {
  .md_flex-column { flex-direction: column; }
}
@media (min-width: 1024px) {
  .lg_flex-column { flex-direction: column; }
}
@media (min-width: 1280px) {
  .xl_flex-column { flex-direction: column; }
}
@media (min-width: 1536px) {
  .xxl_flex-column { flex-direction: column; }
}
.flex-column-reverse { flex-direction: column-reverse; }
@media (min-width: 640px) {
  .sm_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 768px) {
  .md_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 1024px) {
  .lg_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 1280px) {
  .xl_flex-column-reverse { flex-direction: column-reverse; }
}
@media (min-width: 1536px) {
  .xxl_flex-column-reverse { flex-direction: column-reverse; }
}
.flex-shrink-0 { flex-shrink: 0; }
@media (min-width: 640px) {
  .sm_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 768px) {
  .md_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 1024px) {
  .lg_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 1280px) {
  .xl_flex-shrink-0 { flex-shrink: 0; }
}
@media (min-width: 1536px) {
  .xxl_flex-shrink-0 { flex-shrink: 0; }
}
.flex-shrink-1 { flex-shrink: 1; }
@media (min-width: 640px) {
  .sm_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 768px) {
  .md_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 1024px) {
  .lg_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 1280px) {
  .xl_flex-shrink-1 { flex-shrink: 1; }
}
@media (min-width: 1536px) {
  .xxl_flex-shrink-1 { flex-shrink: 1; }
}
.flex-fill { flex: 1 0 0% !important; }
@media (min-width: 640px) {
  .sm_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 768px) {
  .md_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 1024px) {
  .lg_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 1280px) {
  .xl_flex-fill { flex: 1 0 0% !important; }
}
@media (min-width: 1536px) {
  .xxl_flex-fill { flex: 1 0 0% !important; }
}
.grow-1 { flex-grow: 1; }
@media (min-width: 640px) {
  .sm_grow-1 { flex-grow: 1; }
}
@media (min-width: 768px) {
  .md_grow-1 { flex-grow: 1; }
}
@media (min-width: 1024px) {
  .lg_grow-1 { flex-grow: 1; }
}
@media (min-width: 1280px) {
  .xl_grow-1 { flex-grow: 1; }
}
@media (min-width: 1536px) {
  .xxl_grow-1 { flex-grow: 1; }
}
.grow-0 { flex-grow: 0; }
@media (min-width: 640px) {
  .sm_grow-0 { flex-grow: 0; }
}
@media (min-width: 768px) {
  .md_grow-0 { flex-grow: 0; }
}
@media (min-width: 1024px) {
  .lg_grow-0 { flex-grow: 0; }
}
@media (min-width: 1280px) {
  .xl_grow-0 { flex-grow: 0; }
}
@media (min-width: 1536px) {
  .xxl_grow-0 { flex-grow: 0; }
}
.justify-content-space-between { justify-content: space-between; }
@media (min-width: 640px) {
  .sm_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 768px) {
  .md_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 1024px) {
  .lg_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 1280px) {
  .xl_justify-content-space-between { justify-content: space-between; }
}
@media (min-width: 1536px) {
  .xxl_justify-content-space-between { justify-content: space-between; }
}
.justify-content-space-around { justify-content: space-around; }
@media (min-width: 640px) {
  .sm_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 768px) {
  .md_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 1024px) {
  .lg_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 1280px) {
  .xl_justify-content-space-around { justify-content: space-around; }
}
@media (min-width: 1536px) {
  .xxl_justify-content-space-around { justify-content: space-around; }
}
.justify-content-space-evenly { justify-content: space-evenly; }
@media (min-width: 640px) {
  .sm_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 768px) {
  .md_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 1024px) {
  .lg_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 1280px) {
  .xl_justify-content-space-evenly { justify-content: space-evenly; }
}
@media (min-width: 1536px) {
  .xxl_justify-content-space-evenly { justify-content: space-evenly; }
}
.align-items-start { align-items: start; }
@media (min-width: 640px) {
  .sm_align-items-start { align-items: start; }
}
@media (min-width: 768px) {
  .md_align-items-start { align-items: start; }
}
@media (min-width: 1024px) {
  .lg_align-items-start { align-items: start; }
}
@media (min-width: 1280px) {
  .xl_align-items-start { align-items: start; }
}
@media (min-width: 1536px) {
  .xxl_align-items-start { align-items: start; }
}
.align-items-end { align-items: end; }
@media (min-width: 640px) {
  .sm_align-items-end { align-items: end; }
}
@media (min-width: 768px) {
  .md_align-items-end { align-items: end; }
}
@media (min-width: 1024px) {
  .lg_align-items-end { align-items: end; }
}
@media (min-width: 1280px) {
  .xl_align-items-end { align-items: end; }
}
@media (min-width: 1536px) {
  .xxl_align-items-end { align-items: end; }
}
.align-items-center { align-items: center; }
@media (min-width: 640px) {
  .sm_align-items-center { align-items: center; }
}
@media (min-width: 768px) {
  .md_align-items-center { align-items: center; }
}
@media (min-width: 1024px) {
  .lg_align-items-center { align-items: center; }
}
@media (min-width: 1280px) {
  .xl_align-items-center { align-items: center; }
}
@media (min-width: 1536px) {
  .xxl_align-items-center { align-items: center; }
}
.align-items-stretch { align-items: stretch; }
@media (min-width: 640px) {
  .sm_align-items-stretch { align-items: stretch; }
}
@media (min-width: 768px) {
  .md_align-items-stretch { align-items: stretch; }
}
@media (min-width: 1024px) {
  .lg_align-items-stretch { align-items: stretch; }
}
@media (min-width: 1280px) {
  .xl_align-items-stretch { align-items: stretch; }
}
@media (min-width: 1536px) {
  .xxl_align-items-stretch { align-items: stretch; }
}
.text-uppercase { text-transform: uppercase; }
@media (min-width: 640px) {
  .sm_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 768px) {
  .md_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 1024px) {
  .lg_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 1280px) {
  .xl_text-uppercase { text-transform: uppercase; }
}
@media (min-width: 1536px) {
  .xxl_text-uppercase { text-transform: uppercase; }
}
.text-lowercase { text-transform: lowercase; }
@media (min-width: 640px) {
  .sm_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 768px) {
  .md_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 1024px) {
  .lg_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 1280px) {
  .xl_text-lowercase { text-transform: lowercase; }
}
@media (min-width: 1536px) {
  .xxl_text-lowercase { text-transform: lowercase; }
}
.text-capitalize { text-transform: capitalize; }
@media (min-width: 640px) {
  .sm_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 768px) {
  .md_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 1024px) {
  .lg_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 1280px) {
  .xl_text-capitalize { text-transform: capitalize; }
}
@media (min-width: 1536px) {
  .xxl_text-capitalize { text-transform: capitalize; }
}
.text-normal-case { text-transform: none; }
@media (min-width: 640px) {
  .sm_text-normal-case { text-transform: none; }
}
@media (min-width: 768px) {
  .md_text-normal-case { text-transform: none; }
}
@media (min-width: 1024px) {
  .lg_text-normal-case { text-transform: none; }
}
@media (min-width: 1280px) {
  .xl_text-normal-case { text-transform: none; }
}
@media (min-width: 1536px) {
  .xxl_text-normal-case { text-transform: none; }
}
.text-nowrap { white-space: nowrap; }
@media (min-width: 640px) {
  .sm_text-nowrap { white-space: nowrap; }
}
@media (min-width: 768px) {
  .md_text-nowrap { white-space: nowrap; }
}
@media (min-width: 1024px) {
  .lg_text-nowrap { white-space: nowrap; }
}
@media (min-width: 1280px) {
  .xl_text-nowrap { white-space: nowrap; }
}
@media (min-width: 1536px) {
  .xxl_text-nowrap { white-space: nowrap; }
}
.text-muted { color: var(--t-neutral-300); }
@media (min-width: 640px) {
  .sm_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 768px) {
  .md_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 1024px) {
  .lg_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 1280px) {
  .xl_text-muted { color: var(--t-neutral-300); }
}
@media (min-width: 1536px) {
  .xxl_text-muted { color: var(--t-neutral-300); }
}
.bg-muted { background-color: var(--t-neutral-300); }
@media (min-width: 640px) {
  .sm_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 768px) {
  .md_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 1024px) {
  .lg_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 1280px) {
  .xl_bg-muted { background-color: var(--t-neutral-300); }
}
@media (min-width: 1536px) {
  .xxl_bg-muted { background-color: var(--t-neutral-300); }
}
.fw-400 { font-weight: 400 !important; }
@media (min-width: 640px) {
  .sm_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 768px) {
  .md_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-400 { font-weight: 400 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-400 { font-weight: 400 !important; }
}
.fw-500 { font-weight: 500 !important; }
@media (min-width: 640px) {
  .sm_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 768px) {
  .md_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-500 { font-weight: 500 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-500 { font-weight: 500 !important; }
}
.fw-600 { font-weight: 600 !important; }
@media (min-width: 640px) {
  .sm_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 768px) {
  .md_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-600 { font-weight: 600 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-600 { font-weight: 600 !important; }
}
.fw-700 { font-weight: 700 !important; }
@media (min-width: 640px) {
  .sm_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 768px) {
  .md_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-700 { font-weight: 700 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-700 { font-weight: 700 !important; }
}
.fw-semi-bold { font-weight: 600 !important; }
@media (min-width: 640px) {
  .sm_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 768px) {
  .md_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 1024px) {
  .lg_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 1280px) {
  .xl_fw-semi-bold { font-weight: 600 !important; }
}
@media (min-width: 1536px) {
  .xxl_fw-semi-bold { font-weight: 600 !important; }
}
.fs-xs { font-size: 0.625rem !important; }
@media (min-width: 640px) {
  .sm_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 768px) {
  .md_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-xs { font-size: 0.625rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-xs { font-size: 0.625rem !important; }
}
.fs-sm { font-size: 0.75rem !important; }
@media (min-width: 640px) {
  .sm_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 768px) {
  .md_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-sm { font-size: 0.75rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-sm { font-size: 0.75rem !important; }
}
.fs-md { font-size: 0.875rem !important; }
@media (min-width: 640px) {
  .sm_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 768px) {
  .md_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-md { font-size: 0.875rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-md { font-size: 0.875rem !important; }
}
.fs-lg { font-size: 1.125rem !important; }
@media (min-width: 640px) {
  .sm_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 768px) {
  .md_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-lg { font-size: 1.125rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-lg { font-size: 1.125rem !important; }
}
.fs-xl { font-size: 1.25rem !important; }
@media (min-width: 640px) {
  .sm_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 768px) {
  .md_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-xl { font-size: 1.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-xl { font-size: 1.25rem !important; }
}
.fs-2xl { font-size: 1.5rem !important; }
@media (min-width: 640px) {
  .sm_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 768px) {
  .md_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-2xl { font-size: 1.5rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-2xl { font-size: 1.5rem !important; }
}
.fs-3xl { font-size: 1.875rem !important; }
@media (min-width: 640px) {
  .sm_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 768px) {
  .md_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-3xl { font-size: 1.875rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-3xl { font-size: 1.875rem !important; }
}
.fs-4xl { font-size: 2.25rem !important; }
@media (min-width: 640px) {
  .sm_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 768px) {
  .md_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-4xl { font-size: 2.25rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-4xl { font-size: 2.25rem !important; }
}
.fs-5xl { font-size: 3rem !important; }
@media (min-width: 640px) {
  .sm_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 768px) {
  .md_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 1024px) {
  .lg_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 1280px) {
  .xl_fs-5xl { font-size: 3rem !important; }
}
@media (min-width: 1536px) {
  .xxl_fs-5xl { font-size: 3rem !important; }
}
.z-0 { z-index: 0; }
@media (min-width: 640px) {
  .sm_z-0 { z-index: 0; }
}
@media (min-width: 768px) {
  .md_z-0 { z-index: 0; }
}
@media (min-width: 1024px) {
  .lg_z-0 { z-index: 0; }
}
@media (min-width: 1280px) {
  .xl_z-0 { z-index: 0; }
}
@media (min-width: 1536px) {
  .xxl_z-0 { z-index: 0; }
}
.z-1 { z-index: 1; }
@media (min-width: 640px) {
  .sm_z-1 { z-index: 1; }
}
@media (min-width: 768px) {
  .md_z-1 { z-index: 1; }
}
@media (min-width: 1024px) {
  .lg_z-1 { z-index: 1; }
}
@media (min-width: 1280px) {
  .xl_z-1 { z-index: 1; }
}
@media (min-width: 1536px) {
  .xxl_z-1 { z-index: 1; }
}
.z-2 { z-index: 2; }
@media (min-width: 640px) {
  .sm_z-2 { z-index: 2; }
}
@media (min-width: 768px) {
  .md_z-2 { z-index: 2; }
}
@media (min-width: 1024px) {
  .lg_z-2 { z-index: 2; }
}
@media (min-width: 1280px) {
  .xl_z-2 { z-index: 2; }
}
@media (min-width: 1536px) {
  .xxl_z-2 { z-index: 2; }
}
.z-9999 { z-index: 9999; }
@media (min-width: 640px) {
  .sm_z-9999 { z-index: 9999; }
}
@media (min-width: 768px) {
  .md_z-9999 { z-index: 9999; }
}
@media (min-width: 1024px) {
  .lg_z-9999 { z-index: 9999; }
}
@media (min-width: 1280px) {
  .xl_z-9999 { z-index: 9999; }
}
@media (min-width: 1536px) {
  .xxl_z-9999 { z-index: 9999; }
}
.underline { text-decoration: underline; }
@media (min-width: 640px) {
  .sm_underline { text-decoration: underline; }
}
@media (min-width: 768px) {
  .md_underline { text-decoration: underline; }
}
@media (min-width: 1024px) {
  .lg_underline { text-decoration: underline; }
}
@media (min-width: 1280px) {
  .xl_underline { text-decoration: underline; }
}
@media (min-width: 1536px) {
  .xxl_underline { text-decoration: underline; }
}
.line-through { text-decoration: line-through; }
@media (min-width: 640px) {
  .sm_line-through { text-decoration: line-through; }
}
@media (min-width: 768px) {
  .md_line-through { text-decoration: line-through; }
}
@media (min-width: 1024px) {
  .lg_line-through { text-decoration: line-through; }
}
@media (min-width: 1280px) {
  .xl_line-through { text-decoration: line-through; }
}
@media (min-width: 1536px) {
  .xxl_line-through { text-decoration: line-through; }
}
.border-1 { border-radius: 1rem; }
@media (min-width: 640px) {
  .sm_border-1 { border-radius: 1rem; }
}
@media (min-width: 768px) {
  .md_border-1 { border-radius: 1rem; }
}
@media (min-width: 1024px) {
  .lg_border-1 { border-radius: 1rem; }
}
@media (min-width: 1280px) {
  .xl_border-1 { border-radius: 1rem; }
}
@media (min-width: 1536px) {
  .xxl_border-1 { border-radius: 1rem; }
}
.border-0_25 { border-radius: 0.25rem; }
@media (min-width: 640px) {
  .sm_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 768px) {
  .md_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 1024px) {
  .lg_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 1280px) {
  .xl_border-0_25 { border-radius: 0.25rem; }
}
@media (min-width: 1536px) {
  .xxl_border-0_25 { border-radius: 0.25rem; }
}
.border-0_50 { border-radius: 0.5rem; }
@media (min-width: 640px) {
  .sm_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 768px) {
  .md_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 1024px) {
  .lg_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 1280px) {
  .xl_border-0_50 { border-radius: 0.5rem; }
}
@media (min-width: 1536px) {
  .xxl_border-0_50 { border-radius: 0.5rem; }
}
.border-0_75 { border-radius: 0.75rem; }
@media (min-width: 640px) {
  .sm_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 768px) {
  .md_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 1024px) {
  .lg_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 1280px) {
  .xl_border-0_75 { border-radius: 0.75rem; }
}
@media (min-width: 1536px) {
  .xxl_border-0_75 { border-radius: 0.75rem; }
}
.border { border: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border { border: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border { border: 1px solid var(--t-neutral-250); }
}
.border-0 { border-width: 0px; }
@media (min-width: 640px) {
  .sm_border-0 { border-width: 0px; }
}
@media (min-width: 768px) {
  .md_border-0 { border-width: 0px; }
}
@media (min-width: 1024px) {
  .lg_border-0 { border-width: 0px; }
}
@media (min-width: 1280px) {
  .xl_border-0 { border-width: 0px; }
}
@media (min-width: 1536px) {
  .xxl_border-0 { border-width: 0px; }
}
.border-top { border-top: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-top { border-top: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-top { border-top: 1px solid var(--t-neutral-250); }
}
.border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-bottom { border-bottom: 1px solid var(--t-neutral-250); }
}
.border-start { border-left: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-start { border-left: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-start { border-left: 1px solid var(--t-neutral-250); }
}
.border-end { border-right: 1px solid var(--t-neutral-250); }
@media (min-width: 640px) {
  .sm_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 768px) {
  .md_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1024px) {
  .lg_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1280px) {
  .xl_border-end { border-right: 1px solid var(--t-neutral-250); }
}
@media (min-width: 1536px) {
  .xxl_border-end { border-right: 1px solid var(--t-neutral-250); }
}
.opacity-0 { opacity: 0; }
@media (min-width: 640px) {
  .sm_opacity-0 { opacity: 0; }
}
@media (min-width: 768px) {
  .md_opacity-0 { opacity: 0; }
}
@media (min-width: 1024px) {
  .lg_opacity-0 { opacity: 0; }
}
@media (min-width: 1280px) {
  .xl_opacity-0 { opacity: 0; }
}
@media (min-width: 1536px) {
  .xxl_opacity-0 { opacity: 0; }
}
.opacity-10 { opacity: 0.1; }
@media (min-width: 640px) {
  .sm_opacity-10 { opacity: 0.1; }
}
@media (min-width: 768px) {
  .md_opacity-10 { opacity: 0.1; }
}
@media (min-width: 1024px) {
  .lg_opacity-10 { opacity: 0.1; }
}
@media (min-width: 1280px) {
  .xl_opacity-10 { opacity: 0.1; }
}
@media (min-width: 1536px) {
  .xxl_opacity-10 { opacity: 0.1; }
}
.opacity-30 { opacity: 0.3; }
@media (min-width: 640px) {
  .sm_opacity-30 { opacity: 0.3; }
}
@media (min-width: 768px) {
  .md_opacity-30 { opacity: 0.3; }
}
@media (min-width: 1024px) {
  .lg_opacity-30 { opacity: 0.3; }
}
@media (min-width: 1280px) {
  .xl_opacity-30 { opacity: 0.3; }
}
@media (min-width: 1536px) {
  .xxl_opacity-30 { opacity: 0.3; }
}
.opacity-100 { opacity: 1; }
@media (min-width: 640px) {
  .sm_opacity-100 { opacity: 1; }
}
@media (min-width: 768px) {
  .md_opacity-100 { opacity: 1; }
}
@media (min-width: 1024px) {
  .lg_opacity-100 { opacity: 1; }
}
@media (min-width: 1280px) {
  .xl_opacity-100 { opacity: 1; }
}
@media (min-width: 1536px) {
  .xxl_opacity-100 { opacity: 1; }
}
.pe-none { pointer-events: none; }
@media (min-width: 640px) {
  .sm_pe-none { pointer-events: none; }
}
@media (min-width: 768px) {
  .md_pe-none { pointer-events: none; }
}
@media (min-width: 1024px) {
  .lg_pe-none { pointer-events: none; }
}
@media (min-width: 1280px) {
  .xl_pe-none { pointer-events: none; }
}
@media (min-width: 1536px) {
  .xxl_pe-none { pointer-events: none; }
}
.pe-auto { pointer-events: auto; }
@media (min-width: 640px) {
  .sm_pe-auto { pointer-events: auto; }
}
@media (min-width: 768px) {
  .md_pe-auto { pointer-events: auto; }
}
@media (min-width: 1024px) {
  .lg_pe-auto { pointer-events: auto; }
}
@media (min-width: 1280px) {
  .xl_pe-auto { pointer-events: auto; }
}
@media (min-width: 1536px) {
  .xxl_pe-auto { pointer-events: auto; }
}
.outline-none { outline: none; }
@media (min-width: 640px) {
  .sm_outline-none { outline: none; }
}
@media (min-width: 768px) {
  .md_outline-none { outline: none; }
}
@media (min-width: 1024px) {
  .lg_outline-none { outline: none; }
}
@media (min-width: 1280px) {
  .xl_outline-none { outline: none; }
}
@media (min-width: 1536px) {
  .xxl_outline-none { outline: none; }
}
.select-none { user-select: none; }
@media (min-width: 640px) {
  .sm_select-none { user-select: none; }
}
@media (min-width: 768px) {
  .md_select-none { user-select: none; }
}
@media (min-width: 1024px) {
  .lg_select-none { user-select: none; }
}
@media (min-width: 1280px) {
  .xl_select-none { user-select: none; }
}
@media (min-width: 1536px) {
  .xxl_select-none { user-select: none; }
}
.select-text { user-select: text; }
@media (min-width: 640px) {
  .sm_select-text { user-select: text; }
}
@media (min-width: 768px) {
  .md_select-text { user-select: text; }
}
@media (min-width: 1024px) {
  .lg_select-text { user-select: text; }
}
@media (min-width: 1280px) {
  .xl_select-text { user-select: text; }
}
@media (min-width: 1536px) {
  .xxl_select-text { user-select: text; }
}
.select-all { user-select: all; }
@media (min-width: 640px) {
  .sm_select-all { user-select: all; }
}
@media (min-width: 768px) {
  .md_select-all { user-select: all; }
}
@media (min-width: 1024px) {
  .lg_select-all { user-select: all; }
}
@media (min-width: 1280px) {
  .xl_select-all { user-select: all; }
}
@media (min-width: 1536px) {
  .xxl_select-all { user-select: all; }
}
.select-auto { user-select: auto; }
@media (min-width: 640px) {
  .sm_select-auto { user-select: auto; }
}
@media (min-width: 768px) {
  .md_select-auto { user-select: auto; }
}
@media (min-width: 1024px) {
  .lg_select-auto { user-select: auto; }
}
@media (min-width: 1280px) {
  .xl_select-auto { user-select: auto; }
}
@media (min-width: 1536px) {
  .xxl_select-auto { user-select: auto; }
}
.none-none { display: none; }
@media (min-width: 640px) {
  .sm_none-none { display: none; }
}
@media (min-width: 768px) {
  .md_none-none { display: none; }
}
@media (min-width: 1024px) {
  .lg_none-none { display: none; }
}
@media (min-width: 1280px) {
  .xl_none-none { display: none; }
}
@media (min-width: 1536px) {
  .xxl_none-none { display: none; }
}
.row { --bs-gutter-x: 1.5rem; --bs-gutter-y: 0; display: flex; flex-wrap: wrap; margin-top: calc(-1 * var(--bs-gutter-y)); margin-right: calc(-0.5 * var(--bs-gutter-x)); margin-left: calc(-0.5 * var(--bs-gutter-x)); }
.row > * { flex-shrink: 0; width: 100%; max-width: 100%; padding-right: calc(var(--bs-gutter-x) * 0.5); padding-left: calc(var(--bs-gutter-x) * 0.5); margin-top: var(--bs-gutter-y); }
.g-0_25, .gx-0_25 { --bs-gutter-x: 0.25rem; }
.g-0_25, .gy-0_25 { --bs-gutter-y: 0.25rem; }
.g-0_50, .gx-0_50 { --bs-gutter-x: 0.5rem; }
.g-0_50, .gy-0_50 { --bs-gutter-y: 0.5rem; }
.g-0_75, .gx-0_75 { --bs-gutter-x: 0.75rem; }
.g-0_75, .gy-0_75 { --bs-gutter-y: 0.75rem; }
.g-1, .gx-1 { --bs-gutter-x: 1rem; }
.g-1, .gy-1 { --bs-gutter-y: 1rem; }
.col { flex: 1 0 0%; }
.col-2 { flex: 0 0 auto; width: 16.6667% !important; }
.col-3 { flex: 0 0 auto; width: 25% !important; }
.col-4 { flex: 0 0 auto; width: 33.3333% !important; }
.col-5 { flex: 0 0 auto; width: 41.6667% !important; }
.col-6 { flex: 0 0 auto; width: 50% !important; }
.col-7 { flex: 0 0 auto; width: 58.3333% !important; }
.col-8 { flex: 0 0 auto; width: 66.6667% !important; }
.col-9 { flex: 0 0 auto; width: 75% !important; }
.col-10 { flex: 0 0 auto; width: 83.3333% !important; }
.col-11 { flex: 0 0 auto; width: 91.6667% !important; }
.col-12 { flex: 0 0 auto; width: 100% !important; }
.col-auto { flex: 0 0 auto; width: auto !important; }
@media (min-width: 640px) {
  .sm_col { flex: 1 0 0%; }
  .sm_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .sm_col-3 { flex: 0 0 auto; width: 25% !important; }
  .sm_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .sm_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .sm_col-6 { flex: 0 0 auto; width: 50% !important; }
  .sm_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .sm_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .sm_col-9 { flex: 0 0 auto; width: 75% !important; }
  .sm_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .sm_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .sm_col-12 { flex: 0 0 auto; width: 100% !important; }
  .sm_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 768px) {
  .md_col { flex: 1 0 0%; }
  .md_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .md_col-3 { flex: 0 0 auto; width: 25% !important; }
  .md_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .md_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .md_col-6 { flex: 0 0 auto; width: 50% !important; }
  .md_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .md_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .md_col-9 { flex: 0 0 auto; width: 75% !important; }
  .md_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .md_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .md_col-12 { flex: 0 0 auto; width: 100% !important; }
  .md_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 1024px) {
  .lg_col { flex: 1 0 0%; }
  .lg_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .lg_col-3 { flex: 0 0 auto; width: 25% !important; }
  .lg_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .lg_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .lg_col-6 { flex: 0 0 auto; width: 50% !important; }
  .lg_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .lg_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .lg_col-9 { flex: 0 0 auto; width: 75% !important; }
  .lg_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .lg_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .lg_col-12 { flex: 0 0 auto; width: 100% !important; }
  .lg_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 1280px) {
  .xl_col { flex: 1 0 0%; }
  .xl_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .xl_col-3 { flex: 0 0 auto; width: 25% !important; }
  .xl_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .xl_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .xl_col-6 { flex: 0 0 auto; width: 50% !important; }
  .xl_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .xl_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .xl_col-9 { flex: 0 0 auto; width: 75% !important; }
  .xl_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .xl_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .xl_col-12 { flex: 0 0 auto; width: 100% !important; }
  .xl_col-auto { flex: 0 0 auto; width: auto !important; }
}
@media (min-width: 1536px) {
  .xxl_col { flex: 1 0 0%; }
  .xxl_col-2 { flex: 0 0 auto; width: 16.6667% !important; }
  .xxl_col-3 { flex: 0 0 auto; width: 25% !important; }
  .xxl_col-4 { flex: 0 0 auto; width: 33.3333% !important; }
  .xxl_col-5 { flex: 0 0 auto; width: 41.6667% !important; }
  .xxl_col-6 { flex: 0 0 auto; width: 50% !important; }
  .xxl_col-7 { flex: 0 0 auto; width: 58.3333% !important; }
  .xxl_col-8 { flex: 0 0 auto; width: 66.6667% !important; }
  .xxl_col-9 { flex: 0 0 auto; width: 75% !important; }
  .xxl_col-10 { flex: 0 0 auto; width: 83.3333% !important; }
  .xxl_col-11 { flex: 0 0 auto; width: 91.6667% !important; }
  .xxl_col-12 { flex: 0 0 auto; width: 100% !important; }
  .xxl_col-auto { flex: 0 0 auto; width: auto !important; }
}
.sticky-top { position: sticky; top: 0px; z-index: 1; }
.overflow-auto, .overflow-scroll, .scrollbar { scrollbar-width: thin; scrollbar-color: rgba(16, 20, 38, 0.3) transparent; }
.overflow-auto::-webkit-scrollbar, .overflow-scroll::-webkit-scrollbar, .scrollbar::-webkit-scrollbar { appearance: none; width: 6px; height: 6px; scrollbar-color: var(--t-neutral-500); position: absolute; display: block !important; }
.overflow-auto::-webkit-scrollbar-track, .overflow-scroll::-webkit-scrollbar-track, .scrollbar::-webkit-scrollbar-track { background-color: var(--t-neutral-100); }
.overflow-auto::-webkit-scrollbar-thumb, .overflow-scroll::-webkit-scrollbar-thumb, .scrollbar::-webkit-scrollbar-thumb { background-image: ; background-position-x: ; background-position-y: ; background-size: ; background-repeat: ; background-attachment: ; background-origin: ; border-radius: 8px; border: 1px solid transparent; background-clip: padding-box; background-color: var(--t-neutral-500); }
.overflow-auto::-webkit-scrollbar-thumb:hover, .overflow-scroll::-webkit-scrollbar-thumb:hover, .scrollbar::-webkit-scrollbar-thumb:hover { background-color: var(--t-neutral-600); }
.overflow-auto::-webkit-scrollbar-track-piece:start, .overflow-scroll::-webkit-scrollbar-track-piece:start, .scrollbar::-webkit-scrollbar-track-piece:start { background-color: var(--t-neutral-100); }
.overflow-auto::-webkit-scrollbar-track-piece:end, .overflow-scroll::-webkit-scrollbar-track-piece:end, .scrollbar::-webkit-scrollbar-track-piece:end { background-color: var(--t-neutral-100); }
.scrollbar-none { scrollbar-width: none; }
.scrollbar-none::-webkit-scrollbar { }
input { outline: none !important; }
#floating-sidebar-document .offcanvas { --t-w-offcanvas: calc(var(--t-w-sidebar)) !important; }
.--custom-loading-cursor { cursor: progress; }
.--custom-loading-cursor * { cursor: progress; }
#HeaderCoverPageSidebarStyled { width: calc(var(--t-w-sidebar) - 1px); }
#navigation-template { transition: 225ms cubic-bezier(0, 0, 0.2, 1); }
#navigation-template.active { transition: top 0.3s ease-out, opacity 0.3s ease-out; }
.SidebarWrapperStyled { width: calc(var(--t-w-sidebar)) !important; z-index: 9; }
.SidebarWrapperStyled div:has(> .SidebarTitle) { width: 100%; }
.SidebarWrapperStyled .UploadSidebarStyled_desktop { width: 100%; }
.custom-node-chart-wrapper { width: 100%; }
.node-react-component-custom-callout-block { width: 100%; }
.card-download-wrapper { position: fixed; left: -1000px; z-index: -1; }
#ai-editor-container #water-mark, #ai-editor-container .watermark-action { display: none; }
body:has(#GraphicHeaderWrapper #editor:not(.selected)) #GEFixedBottomBar { display: none; }
@media (min-width: 1024px) {
  .frUA-d .copy-tooltip:hover { background: rgb(232, 238, 252) !important; }
}
.bARDHa { position: absolute; top: 8px; right: 8px; display: flex; align-items: center; gap: 8px; z-index: 1; transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out; }
.bARDHa .downloading { opacity: 1 !important; border: 1px solid var(--t-neutral-300) !important; }
.bARDHa .card-actions-btn { display: flex; width: 32px; height: 32px; justify-content: center; align-items: center; gap: 8px; cursor: pointer; border-radius: 999px; border: 1px solid rgb(0, 0, 0); background: rgb(255, 255, 255); color: rgb(31, 33, 36); transition: background-color 0.3s ease-in-out, border-color 0.3s ease-in-out, color 0.3s ease-in-out; }
@media (hover: hover) {
  .bARDHa .card-actions-btn:hover { background-color: rgb(232, 238, 252); border-color: rgb(207, 214, 221); }
}
.bARDHa .card-actions-btn:active { background-color: rgb(255, 255, 255); border-color: rgb(207, 214, 221); color: rgb(30, 13, 255); }
.bARDHa .card-actions-btn:active svg { color: rgb(30, 13, 255); }
.bLNoIb { border-radius: 14px; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; cursor: pointer; }
.bLNoIb #preview-container { transition: border-color 0.3s ease-in-out; }
.bLNoIb.active #preview-container { border-color: rgb(30, 13, 255) !important; }
@media (hover: hover) {
  .bLNoIb:hover #preview-container { border-color: rgb(30, 13, 255) !important; }
}
.bLNoIb .graphic-card-actions-btn { opacity: 1; display: flex; width: 32px; height: 32px; justify-content: center; align-items: center; gap: 8px; cursor: pointer; border-radius: 999px; border: 1px solid rgb(0, 0, 0); background-color: rgb(255, 255, 255); color: rgb(31, 33, 36); transition: background-color 0.3s ease-in-out, border-color 0.3s ease-in-out, color 0.3s ease-in-out, opacity 0.3s ease-in-out; }
@media (hover: hover) {
  .bLNoIb .graphic-card-actions-btn { opacity: 0; }
}
.bLNoIb .graphic-card-actions-btn.--show { opacity: 1 !important; }
@media (hover: hover) {
  .bLNoIb:hover .graphic-card-actions-btn { opacity: 1 !important; }
}
.bLNoIb .card-content { border-radius: 10px; }
.bLNoIb .card-content:hover { border-radius: 14px; }
.bLNoIb .card-content.form { align-items: initial; justify-content: initial; background-color: rgb(255, 255, 255); }
.bLNoIb .form-preview { position: relative; display: flex; align-items: center; justify-content: center; height: 100%; }
.bLNoIb .form-preview .editor-container { visibility: visible; opacity: 1; transform: scale(0.1875); position: absolute; top: 0px; left: 0px; width: 800px; transform-origin: left top; }
.bLNoIb .form-preview .editor-container #dynamic-form-editor { align-items: initial; pointer-events: none; }
.bLNoIb .form-preview .editor-container .tiptap { margin: 0px; }
.ecAIhm { position: fixed; z-index: 2000; width: 400px; min-height: 324px; padding: 0px 10px; display: flex; flex-direction: column; gap: 16px; border-radius: 10px; border: 1px solid rgb(244, 246, 249); background-color: rgb(255, 255, 255); box-shadow: rgba(31, 33, 36, 0.12) 0px 16px 32px 0px; box-sizing: border-box; scroll-behavior: smooth; overflow: hidden; visibility: visible !important; scrollbar-width: none !important; }
.ecAIhm::-webkit-scrollbar { display: none !important; }
.ecAIhm * { box-sizing: border-box; font-family: Inter, Arial; }
@media screen and (max-width: 1024px) {
  .ecAIhm { bottom: 0px; max-height: 80vh; min-height: 80vh; z-index: 2999; width: calc(100%) !important; top: unset !important; border-bottom-left-radius: 0px !important; border-bottom-right-radius: 0px !important; }
}
.sHQZF { display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 100%; }
.sHQZF > div { cursor: pointer; }
.cPOjrv { display: flex; flex-direction: column; width: 100%; gap: 16px; }
.jrJiJb { display: flex; flex-direction: column; gap: 8px; padding-left: 6px; padding-right: 6px; }
.eTRAUh { display: flex; flex-direction: row; width: 100%; justify-content: space-between; padding: 10px 16px; box-sizing: border-box; border-radius: 999px; height: 36px; border: 1px solid rgb(207, 214, 221); }
.hquVcM { display: flex; padding: 6px 0px; align-items: center; gap: 8px; flex: 1 0 0px; }
.dVJsyn { margin: auto; display: flex; flex-direction: row; gap: 8px; align-items: center; justify-content: center; width: 100%; border: none; cursor: pointer; background-color: rgb(233, 238, 243); border-radius: 999px; padding: 8px 24px; box-sizing: border-box; transition: background-color 0.4s ease-in-out; height: 32px; }
.dVJsyn svg { width: 16px; height: 16px; }
.dVJsyn:hover { background-color: rgb(207, 214, 221); }
.jLhqrF { position: fixed; width: 100%; height: 100%; top: 0px; left: 0px; z-index: 1999; }
.qJOdc { display: flex; align-items: start; gap: 8px; flex-wrap: wrap; }
.jMzncs { display: flex; flex-direction: column; gap: 4px; align-items: center; cursor: pointer; padding: 4px; border-radius: 6px; width: calc(20% - 6.4px); height: max-content; }
.jMzncs:hover > .share-icon-wrapper { background: var(--t-bg-hover); }
.lmkqQP { display: flex; flex-direction: column; gap: 4px; align-items: center; cursor: not-allowed; padding: 4px; border-radius: 6px; width: calc(20% - 6.4px); height: max-content; }
.lmkqQP:hover > .share-icon-wrapper { background: var(--t-bg-hover); }
.bWCtfd { height: 48px; width: 48px; padding: 12px; border: 1px solid rgb(207, 214, 221); border-radius: 100%; display: flex; justify-content: center; align-items: center; background: rgb(255, 255, 255); }
.jBWZLn { height: 48px; width: 48px; padding: 12px; border: 1px solid rgb(207, 214, 221); border-radius: 100%; display: flex; justify-content: center; align-items: center; background: var(--t-bg-hover); }
.hhXmYE { font-size: 10px; font-weight: 500; word-break: break-word; line-height: 150%; text-align: center; color: rgb(31, 33, 36); }
.gfRRyK { font-size: 10px; font-weight: 500; word-break: break-word; line-height: 150%; text-align: center; color: rgb(30, 13, 255); }
.hjTwwe { height: 100%; position: relative; pointer-events: auto; }
.hjTwwe #panel h1 { display: none; }
.hjTwwe #editor { margin: auto; }
.ctSKxl .text-label-required::after { content: "*"; color: rgb(251, 4, 33); font-size: 16px; font-style: normal; font-weight: 500; line-height: 20px; }
.ctSKxl .text-label { font-size: 12px; font-weight: 600; line-height: 18.2px; text-align: left; color: rgb(43, 41, 63); }
.gYteDH { display: flex; flex-direction: column; gap: 4px; }
.gYteDH .title-container { font-family: var(--t-font-family); display: flex; justify-content: space-between; }
@media screen and (max-width: 768px) {
  .gYteDH .title-container { margin-bottom: 4px; }
}
.cFUOTL { height: 42px; padding: 0px; color: rgb(43, 41, 63); border: 0px solid rgb(152, 164, 174); font-size: 12px; line-height: 20px; resize: none; font-family: var(--t-font-family); font-weight: 500 !important; }
.cFUOTL::placeholder { color: rgb(97, 106, 125); }
.dgCsEZ { display: none; }
.dgCsEZ * { box-sizing: content-box; }
.dgCsEZ .custom-textarea { min-height: 42px; color: rgb(43, 41, 63); font-size: 12px; font-weight: 500; line-height: 24px; width: 100%; resize: none; border: none; overflow: auto; outline: none; box-shadow: none; }
.dgCsEZ .custom-textarea textarea { border: none; overflow: auto; outline: none; font-weight: 400; box-shadow: none; }
.dgCsEZ .custom-textarea textarea:hover, .dgCsEZ .custom-textarea textarea:focus-visible { appearance: none; outline: 0px !important; box-shadow: none !important; }
.gpclYI { display: flex; align-items: center; gap: 4px; border: 1px solid var(--t-neutral-300); border-radius: 100px; padding: 8px 16px; color: rgb(30, 13, 255); background-color: rgb(255, 255, 255); height: 32px; }
@media (hover: hover) {
  .gpclYI:hover:not(:active):not(:focus) { background-color: rgb(232, 238, 252); color: rgb(31, 33, 36); }
}
.gpclYI:focus, .gpclYI:active { color: rgb(30, 13, 255); }
.bzfgRB { height: 100%; flex: 1 1 0%; }
.bzfgRB .suggestion-tag { width: calc(100% - 8px); }
.gCFWPc { height: calc(100% - 80px); display: flex; flex-direction: column; width: 100%; background: rgb(255, 255, 255); border-radius: 8px; margin: auto; position: relative; gap: 12px; }
.eSQfPB { display: flex; justify-content: space-between; align-items: center; padding-bottom: 0px; padding-left: 0px; }
.hGpvYP { display: flex; flex: 1 1 0%; gap: 8px; height: 32px; }
.ehvxaS { width: 24px; height: 24px; background: rgb(97, 106, 125); border-radius: 50%; flex-shrink: 0; display: flex; justify-content: center; align-items: center; }
.kSbBOY { width: 14px; height: 14px; border-top: 2px solid rgb(255, 255, 255); border-radius: 50%; transform: rotate(0deg); }
.fGmrxQ { position: relative; width: 100%; height: 100%; }
.fGmrxQ svg { width: 100%; height: 100%; position: absolute; top: 0px; left: 0px; }
.fGmrxQ .remove-watermark-button { position: absolute; right: 4px; top: 4px; }
.tLbjv { position: relative; width: 100%; height: 100%; }
.tLbjv svg { width: 100%; height: 100%; position: absolute; top: 0px; left: 0px; }
.tLbjv .remove-watermark-button { position: absolute; left: 4px; bottom: 4px; }
.fMzxWD { width: 100%; height: 100%; position: relative; pointer-events: auto; }
.fMzxWD .remove-watermark-button { position: absolute; right: 4px; top: 4px; }
.VQtJo { width: 100%; height: 100%; transform: scale(0.4, 0.400358); transform-origin: 0px 0px; opacity: 1; position: relative; clip-path: path("M 675 0 H 225 L 0 390.9 L 225 781.8 H 675 L 900 390.9"); }
.cdbYBA { width: 100%; height: 100%; transform: scale(0.4, 0.400358); transform-origin: 0px 0px; opacity: 1; position: relative; clip-path: path("M 675 0 H 225 L 0 390.9 L 225 781.8 H 675 L 900 390.9"); }
.hhaNku { position: relative; width: 100%; height: 100%; }
.hCEiee { position: absolute; top: 0px; left: 0px; transform: scale(1); transform-origin: 0px 0px; }
.hahgma { width: 100%; overflow: hidden; position: absolute; display: flex; align-items: center; justify-content: center; top: 0px; left: 0px; }
.kZURrY { -webkit-font-smoothing: antialiased; padding: 0px 0px 0px 20px; font-family: Arial !important; }
.kZURrY * { list-style-type: none; list-style-position: outside; font-family: Arial !important; }
.fwNbrD { width: 100%; height: 100%; outline: none; overflow-wrap: break-word; word-break: break-word; white-space: normal; padding: 0px 8px; -webkit-font-smoothing: antialiased; cursor: default; font-family: Roboto !important; }
.fwNbrD * { font-family: Roboto !important; box-sizing: border-box; }
.fwNbrD span { display: inline-block; width: 100%; }
.fwNbrD .primary-field { position: relative; border-bottom: none; }
.fwNbrD p { margin: 5px; }
.fwNbrD ul { margin: 0px; padding-left: 1.7em; }
.fwNbrD ul li { padding-left: 5%; }
.dmcoiH { width: 100%; height: 100%; outline: none; overflow-wrap: break-word; word-break: break-word; white-space: normal; padding: 0px 8px; -webkit-font-smoothing: antialiased; cursor: default; font-family: Montserrat !important; }
.dmcoiH * { font-family: Montserrat !important; box-sizing: border-box; }
.dmcoiH span { display: inline-block; width: 100%; }
.dmcoiH .primary-field { position: relative; border-bottom: none; }
.dmcoiH p { margin: 5px; }
.dmcoiH ul { margin: 0px; padding-left: 1.7em; }
.dmcoiH ul li { padding-left: 5%; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-Regular.ttf") format("truetype"); font-weight: 400; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-Medium.ttf") format("truetype"); font-weight: 500; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-SemiBold.ttf") format("truetype"); font-weight: 600; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-Bold.ttf") format("truetype"); font-weight: 700; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-ExtraBold.ttf") format("truetype"); font-weight: 800; font-display: swap; }
@font-face { font-family: "Brush Script MT"; src: url("https://editors-cdn.template.net/font-family/brush-script-mt/Brush-Script-MT.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Times; src: url("https://editors-cdn.template.net/font-family/times/Times.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Verdana; src: url("https://editors-cdn.template.net/font-family/verdana/Verdana-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Verdana; src: url("https://editors-cdn.template.net/font-family/verdana/Verdana-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Verdana; src: url("https://editors-cdn.template.net/font-family/verdana/Verdana.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Tahoma; src: url("https://editors-cdn.template.net/font-family/tahoma/Tahoma-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Tahoma; src: url("https://editors-cdn.template.net/font-family/tahoma/Tahoma.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Trebuchet MS"; src: url("https://editors-cdn.template.net/font-family/trebuchet-ms/Trebuchet-MS-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: "Trebuchet MS"; src: url("https://editors-cdn.template.net/font-family/trebuchet-ms/Trebuchet-MS.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Garamond; src: url("https://editors-cdn.template.net/font-family/garamond/Garamond.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Courier New"; src: url("https://editors-cdn.template.net/font-family/courier-new/Courier-New.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: "Century Gothic"; src: url("https://editors-cdn.template.net/font-family/century-gothic/Century-Gothic.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Century Gothic"; src: url("https://editors-cdn.template.net/font-family/century-gothic/Century-Gothic-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman-Bold-Italic.ttf") format("truetype"); font-weight: 700; font-style: italic; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman-Italic.ttf") format("truetype"); font-weight: 400; font-style: italic; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman.ttf") format("truetype"); font-weight: 400; font-style: normal; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman-Bold.ttf") format("truetype"); font-weight: 700; font-style: normal; }
@font-face { font-family: "Avenir Next"; src: url("https://editors-cdn.template.net/font-family/avenir-next/Avenir-Next-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: "Avenir Next"; src: url("https://editors-cdn.template.net/font-family/avenir-next/Avenir-Next-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: "Avenir Next"; src: url("https://editors-cdn.template.net/font-family/avenir-next/Avenir-Next.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Sifonn Basic Outline"; font-display: swap; src: local("Sifonn Basic Outline"), url("https://editors-cdn.template.net/font-family/SIFONN_BASIC_OUTLINE.otf") format("opentype"); }
@font-face { font-family: "Brittany Signature"; font-display: swap; src: local("Brittany Signature"), url("https://editors-cdn.template.net/font-family/BrittanySignature.ttf") format("truetype"); }
@font-face { font-family: "Montagu Slab"; font-display: swap; src: local("Montagu Slab"), url("https://editors-cdn.template.net/font-family/MontaguSlab-Regular.ttf") format("truetype"); }
@font-face { font-family: "Montagu Slab"; font-display: swap; font-weight: bold; src: local("Montagu Slab"), url("https://editors-cdn.template.net/font-family/MontaguSlab-Bold.ttf") format("truetype"); }
@font-face { font-family: "Zen Dots"; font-display: swap; src: local("Zen Dots"), url("https://editors-cdn.template.net/font-family/ZenDots-Regular.woff2") format("truetype"); }
@font-face { font-family: Teresa; font-display: swap; font-weight: bold; src: local("Teresa Bold"), url("https://editors-cdn.template.net/font-family/Teresa-Bold.ttf") format("truetype"); }
@font-face { font-family: Teresa; font-display: swap; src: local("Teresa Semi Bold"), url("https://editors-cdn.template.net/font-family/Teresa-Semibold.ttf") format("truetype"); }
@font-face { font-family: Steppe; font-display: swap; src: local("Steppe"), url("https://editors-cdn.template.net/font-family/Steppe.ttf") format("truetype"); }
@font-face { font-family: "South Town"; font-display: swap; src: local("South Town"), url("https://editors-cdn.template.net/font-family/SouthTown.otf") format("truetype"); }
@font-face { font-family: Sometimes; font-display: swap; font-weight: bold; src: local("Sometimes"), url("https://editors-cdn.template.net/font-family/SometimesBold.otf") format("truetype"); }
@font-face { font-family: Sometimes; font-display: swap; src: local("Sometimes"), url("https://editors-cdn.template.net/font-family/Sometimes.otf") format("truetype"); }
@font-face { font-family: Blackbird; font-display: swap; src: local("Blackbird"), url("https://editors-cdn.template.net/font-family/blackbird.otf") format("truetype"); }
@font-face { font-family: Now; font-display: swap; src: local("Now"), url("https://editors-cdn.template.net/font-family/now.regular.otf") format("truetype"); }
@font-face { font-family: Now; font-display: swap; src: local("Now Bold"), url("https://editors-cdn.template.net/font-family/now.bold.otf") format("truetype"); }
@font-face { font-family: Norwester; font-display: swap; src: local("Norwester"), url("https://editors-cdn.template.net/font-family/norwester.otf") format("truetype"); }
@font-face { font-family: Moniqa; font-display: swap; src: local("Moniqa"), url("https://editors-cdn.template.net/font-family/Moniqa.ttf") format("truetype"); }
@font-face { font-family: Lovelo; font-display: swap; src: local("Lovelo"), url("https://editors-cdn.template.net/font-family/Lovelo.otf") format("truetype"); }
@font-face { font-family: Lovelo; font-display: swap; src: local("Lovelo Bold"), url("https://editors-cdn.template.net/font-family/LoveloBold.otf") format("truetype"); }
@font-face { font-family: "League Spartan"; font-display: swap; font-weight: bold; src: local("Lovelo Bold"), url("https://editors-cdn.template.net/font-family/LeagueSpartan-Bold.otf") format("truetype"); }
@font-face { font-family: "La Clef"; font-display: swap; src: local("La Clef"), url("https://editors-cdn.template.net/font-family/LaClef-Regular.otf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; src: local("Kollektif"), url("https://editors-cdn.template.net/font-family/Kollektif.ttf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; font-weight: bold; src: local("Kollektif Bold"), url("https://editors-cdn.template.net/font-family/Kollektif-Bold.ttf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; font-weight: bold; font-style: italic; src: local("Kollektif Bold Italic"), url("https://editors-cdn.template.net/font-family/Kollektif-BoldItalic.ttf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; font-style: italic; src: local("Kollektif Italic"), url("https://editors-cdn.template.net/font-family/Kollektif-Italic.ttf") format("truetype"); }
@font-face { font-family: Kioea; font-display: swap; src: local("Kioea"), url("https://editors-cdn.template.net/font-family/Kioea.ttf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; src: local("Haskoy"), url("https://editors-cdn.template.net/font-family/Haskoy-Regular.otf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; font-weight: bold; src: local("Haskoy Bold"), url("https://editors-cdn.template.net/font-family/Haskoy-Bold.otf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; font-weight: bold; font-style: italic; src: local("Haskoy Bold Italic"), url("https://editors-cdn.template.net/font-family/Haskoy-BoldItalic.otf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; font-style: italic; src: local("Haskoy Italic"), url("https://editors-cdn.template.net/font-family/Haskoy-Italic.otf") format("truetype"); }
@font-face { font-family: Gora; font-display: swap; src: local("Gora"), url("https://editors-cdn.template.net/font-family/Gora-Free.ttf") format("truetype"); }
@font-face { font-family: "Glacial Indifference"; font-display: swap; src: local("Glacial Indifference Regular"), url("https://editors-cdn.template.net/font-family/GlacialIndifference-Regular.otf") format("truetype"); }
@font-face { font-family: "Glacial Indifference"; font-display: swap; font-weight: bold; src: local("Glacial Indifference Bold"), url("https://editors-cdn.template.net/font-family/GlacialIndifference-Bold.otf") format("truetype"); }
@font-face { font-family: Genesys; font-display: swap; src: local("Genesys"), url("https://editors-cdn.template.net/font-family/Genesys.ttf") format("truetype"); }
@font-face { font-family: "Data Twenty"; font-display: swap; src: local("Data Twenty"), url("https://editors-cdn.template.net/font-family/DataTwenty.otf") format("truetype"); }
@font-face { font-family: "Blueberry Sans"; font-display: swap; src: local("Blueberry Sans"), url("https://editors-cdn.template.net/font-family/BlueberrySans-Regular.otf") format("truetype"); }
@font-face { font-family: "Blueberry Sans"; font-display: swap; font-weight: bold; src: local("Blueberry Sans Bold"), url("https://editors-cdn.template.net/font-family/BlueberrySans-Bold.otf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; src: local("Bitter Pro"), url("https://editors-cdn.template.net/font-family/BitterPro-Regular.ttf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; font-weight: bold; src: local("Bitter Pro Bold"), url("https://editors-cdn.template.net/font-family/BitterPro-Bold.ttf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; font-style: italic; src: local("Bitter Pro Italic"), url("https://editors-cdn.template.net/font-family/BitterPro-Italic.ttf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; font-weight: bold; font-style: italic; src: local("Bitter Pro Bold Italic"), url("https://editors-cdn.template.net/font-family/BitterPro-BoldItalic.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; font-weight: bold; font-style: italic; src: local("Barracuda Bold Italic"), url("https://editors-cdn.template.net/font-family/Barracuda-BoldItalic.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; src: local("Barracuda"), url("https://editors-cdn.template.net/font-family/BitterPro-Regular.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; font-weight: bold; src: local("Barracuda Bold"), url("https://editors-cdn.template.net/font-family/BitterPro-Bold.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; font-style: italic; src: local("Barracuda Italic"), url("https://editors-cdn.template.net/font-family/BitterPro-Italic.ttf") format("truetype"); }
@font-face { font-family: "Aber Mono Bold"; font-display: swap; src: local("Aber Mono Bold"), url("https://editors-cdn.template.net/font-family/Aber-Mono-Bold.otf") format("truetype"); }
@font-face { font-family: "Aber Mono Light"; font-display: swap; src: local("Aber Mono Light"), url("https://editors-cdn.template.net/font-family/Aber-Mono-Light.otf") format("truetype"); }
@font-face { font-family: "Aber Mono Regular"; font-display: swap; src: local("Aber Mono Regular"), url("https://editors-cdn.template.net/font-family/Aber-Mono-Regular.otf") format("truetype"); }
@font-face { font-family: "Adventure Hollow"; font-display: swap; src: local("Adventure Hollow"), url("https://editors-cdn.template.net/font-family/AdventureHollow.otf") format("truetype"); }
@font-face { font-family: Adventure; font-display: swap; src: local("Adventure"), url("https://editors-cdn.template.net/font-family/Adventure.otf") format("truetype"); }
@font-face { font-family: "Bifocals Black Italic"; font-display: swap; src: local("Bifocals Black Italic"), url("https://editors-cdn.template.net/font-family/BifocalsBlackItalic.otf") format("truetype"); }
@font-face { font-family: "Bifocals Black"; font-display: swap; src: local("Bifocals Black"), url("https://editors-cdn.template.net/font-family/BifocalsBlack.otf") format("truetype"); }
@font-face { font-family: "Bifocals Italic"; font-display: swap; src: local("Bifocals Italic"), url("https://editors-cdn.template.net/font-family/BifocalsItalic.otf") format("truetype"); }
@font-face { font-family: Bifocals; font-display: swap; src: local("Bifocals"), url("https://editors-cdn.template.net/font-family/Bifocals.otf") format("truetype"); }
@font-face { font-family: "Casanova Font Free"; font-display: swap; src: local("Casanova Font Free"), url("https://editors-cdn.template.net/font-family/CasanovaFontFree.ttf") format("truetype"); }
@font-face { font-family: Droid; font-display: swap; src: local("Droid"), url("https://editors-cdn.template.net/font-family/Droid.otf") format("truetype"); }
@font-face { font-family: FirstFun; font-display: swap; src: local("FirstFun"), url("https://editors-cdn.template.net/font-family/FirstFun.otf") format("truetype"); }
@font-face { font-family: Galgo; font-display: swap; src: local("Galgo"), url("https://editors-cdn.template.net/font-family/Galgo.ttf") format("truetype"); }
@font-face { font-family: GarciaMarquez; font-display: swap; src: local("GarciaMarquez"), url("https://editors-cdn.template.net/font-family/GarciaMarquez.otf") format("truetype"); }
@font-face { font-family: "GarmentDistrict Regular"; font-display: swap; src: local("GarmentDistrict Regular"), url("https://editors-cdn.template.net/font-family/GarmentDistrict-Regular.otf") format("truetype"); }
@font-face { font-family: getaway; font-display: swap; src: local("getaway"), url("https://editors-cdn.template.net/font-family/getaway.otf") format("truetype"); }
@font-face { font-family: ilyas; font-display: swap; src: local("ilyas"), url("https://editors-cdn.template.net/font-family/ilyas.otf") format("truetype"); }
@font-face { font-family: "ImperialScript Regular"; font-display: swap; src: local("ImperialScript Regular"), url("https://editors-cdn.template.net/font-family/ImperialScript-Regular.ttf") format("truetype"); }
@font-face { font-family: Jasper; font-display: swap; src: local("Jasper"), url("https://editors-cdn.template.net/font-family/Jasper.otf") format("truetype"); }
@font-face { font-family: KOGOK; font-display: swap; src: local("KOGOK"), url("https://editors-cdn.template.net/font-family/KOGOK.otf") format("truetype"); }
@font-face { font-family: Males; font-display: swap; src: local("Males"), url("https://editors-cdn.template.net/font-family/Males.ttf") format("truetype"); }
@font-face { font-family: "MeaCulpa Regular"; font-display: swap; src: local("MeaCulpa Regular"), url("https://editors-cdn.template.net/font-family/MeaCulpa-Regular.ttf") format("truetype"); }
@font-face { font-family: "Mohaw Regular"; font-display: swap; src: local("Mohaw Regular"), url("https://editors-cdn.template.net/font-family/Mohaw-Regular.otf") format("truetype"); }
@font-face { font-family: "MuskegonCFSemiBold SemiBold"; font-display: swap; src: local("MuskegonCFSemiBold SemiBold"), url("https://editors-cdn.template.net/font-family/MuskegonCFSemiBold-SemiBold.otf") format("truetype"); }
@font-face { font-family: "NeutralFace Bold"; font-display: swap; src: local("NeutralFace Bold"), url("https://editors-cdn.template.net/font-family/NeutralFace-Bold.otf") format("truetype"); }
@font-face { font-family: NeutralFace; font-display: swap; src: local("NeutralFace"), url("https://editors-cdn.template.net/font-family/NeutralFace.otf") format("truetype"); }
@font-face { font-family: "Nocturne Rough"; font-display: swap; src: local("Nocturne Rough"), url("https://editors-cdn.template.net/font-family/Nocturne-Rough.otf") format("truetype"); }
@font-face { font-family: Nocturne; font-display: swap; src: local("Nocturne"), url("https://editors-cdn.template.net/font-family/Nocturne.ttf") format("truetype"); }
@font-face { font-family: NocturneRough; font-display: swap; src: local("NocturneRough"), url("https://editors-cdn.template.net/font-family/NocturneRough.ttf") format("truetype"); }
@font-face { font-family: "Praise Regular"; font-display: swap; src: local("Praise Regular"), url("https://editors-cdn.template.net/font-family/Praise-Regular.ttf") format("truetype"); }
@font-face { font-family: "Protomo Outline"; font-display: swap; src: local("Protomo Outline"), url("https://editors-cdn.template.net/font-family/Protomo-Outline.otf") format("truetype"); }
@font-face { font-family: Protomo; font-display: swap; src: local("Protomo"), url("https://editors-cdn.template.net/font-family/Protomo.otf") format("truetype"); }
@font-face { font-family: Sesenta; font-display: swap; src: local("Sesenta"), url("https://editors-cdn.template.net/font-family/Sesenta.otf") format("truetype"); }
@font-face { font-family: "Stay Classy SLDT"; font-display: swap; src: local("Stay Classy SLDT"), url("https://editors-cdn.template.net/font-family/StayClassySLDT.ttf") format("truetype"); }
@font-face { font-family: "Qanaya Regular"; font-display: swap; font-style: italic; src: local("Qanaya Regular"), url("https://editors-cdn.template.net/font-family/Qanaya-Regular.otf") format("truetype"); }
@font-face { font-family: "Qanaya Regular"; font-display: swap; font-style: italic; src: local("Qanaya Regular"), url("https://editors-cdn.template.net/font-family/Qanaya-Round.otf") format("truetype"); }
@font-face { font-family: "Brittany Signature"; font-display: swap; src: local("Brittany Signature"), url("https://editors-cdn.template.net/font-family/BrittanySignature.ttf") format("truetype"); }
#dashboard .chat-container #panel-setting-wrapper { position: absolute; top: 0px; width: var(--t-w-sidebar); z-index: -1; }
.fLXjDf { animation: 1s linear 0s infinite normal none running cqkDSr; transform-origin: center center; }
.huMHnX { padding: 16px 6px 0px; }
.fTPXLK { display: flex; align-items: center; gap: 8px; align-self: stretch; border: 1px solid var(--t-neutral-30, #e5e7eb); border-radius: 100px; padding: 4px 4px 4px 1rem; }
.jOMXSE { background: rgb(242, 245, 253) !important; }
.jOMXSE:active { color: var(--t-neutral-900) !important; }
.jOMXSE:hover { background: rgb(207, 214, 221) !important; }
@media screen and (max-width: 768px) {
  .jOMXSE:hover { background: rgb(242, 245, 253) !important; }
}
.bUVnzL { display: flex; align-items: center; justify-content: center; background: var(--t-primary-50); border-radius: 0.5rem; padding: 1rem; gap: 1.5rem; width: 100%; max-width: 480px; margin: 0px auto; cursor: pointer; }
.iYVwKX { color: var(--t-neutral-900); font-weight: 500; font-size: 0.75rem; }
.hjSIwo { background: var(--t-neutral-600); border: none; border-radius: 100px; width: 3rem; height: 1.5rem; position: relative; cursor: pointer; outline: none; display: flex; align-items: center; padding: 0px; }
.jNTfha { position: absolute; left: 0.25rem; transition: left 0.2s; width: 1rem; height: 1rem; background: var(--t-neutral-50); border-radius: 50%; box-shadow: rgba(0, 0, 0, 0.08) 0px 2px 8px; display: block; }
.hQjaHg { width: 100%; min-height: 76px; background: linear-gradient(60deg, rgb(5, 56, 255) 13.4%, rgb(107, 87, 245) 86.6%); cursor: pointer; padding: 12px 2rem 0px; display: flex; justify-content: space-between; }
.efSeEC { flex: 1 1 0%; display: flex; cursor: pointer; gap: 0.5rem; }
.efSeEC > svg { margin-top: 0.5rem; }
.dXLwWk { color: rgb(255, 255, 255); font-size: 0.875rem; text-align: center; position: relative; flex: 1 1 0%; }
.bvvAIH { position: relative; }
.bvvAIH > svg { position: absolute; left: 6px; top: -4px; }
.dZJUuF { padding-top: 0.375rem; }
.kxszjX { display: flex; align-items: center; justify-content: center; gap: 0.5rem; height: 32px; font-weight: 500; padding-inline: 1rem !important; color: var(--t-primary-500) !important; font-size: 12px !important; }
.gGeJDr { display: flex; align-items: center; justify-content: center; width: 24px; height: 24px; }
.ficPL { margin-bottom: 16px; padding: 0px 10px; display: flex; flex-direction: column; gap: 16px; overflow: hidden auto; min-height: 264px; scroll-behavior: smooth; scrollbar-width: none !important; }
.ficPL::-webkit-scrollbar { display: none !important; }
.fcFLtJ .MuiTooltip-arrow { color: rgb(34, 43, 69); }
.fcFLtJ .MuiTooltip-tooltip { background-color: rgb(34, 43, 69); color: rgb(255, 255, 255); box-shadow: none; }
.dkcrOm { width: 24px; height: 24px; display: flex; justify-content: center; align-items: center; cursor: pointer; opacity: 1; border-radius: 8px; }
.dkcrOm:hover { background: rgba(16, 20, 38, 0.05); }
.ikgdZT { width: 24px; height: 24px; display: flex; justify-content: center; align-items: center; opacity: 0.5; border-radius: 8px; pointer-events: none; }
.gVOpGo { cursor: pointer; user-select: none; display: flex; align-items: center; border: 1px solid transparent; min-height: 24px; min-width: 24px; padding: 8px; border-radius: 6px; opacity: 0.5; pointer-events: none; color: rgb(222, 225, 229); }
@media screen and (min-width: 1240px) {
  .gVOpGo:hover { background-color: rgb(245, 247, 250); }
}
.hWdOhv { cursor: pointer; user-select: none; display: flex; align-items: center; border: 1px solid transparent; min-height: 24px; min-width: 24px; padding: 8px; border-radius: 6px; opacity: 1; pointer-events: auto; color: rgb(222, 225, 229); }
@media screen and (min-width: 1240px) {
  .hWdOhv:hover { background-color: rgb(245, 247, 250); }
}
.kugcVy { display: flex; }
.kugcVy > * { flex-shrink: 0; }
.gA-DDFW { display: flex; justify-content: space-between; align-items: center; }
.gA-DDFW > * { flex-shrink: 0; }
.kwIIgh { display: flex; align-items: center; gap: 8px; }
.kwIIgh > * { flex-shrink: 0; }
.cDjpbN { display: flex; gap: 16px; }
.cDjpbN > * { flex-shrink: 0; }
.kxKAMY { display: flex; justify-content: flex-end; align-items: center; gap: 8px; }
.kxKAMY > * { flex-shrink: 0; }
.fzzjuM { display: flex; align-items: center; gap: 10px; }
.fzzjuM > * { flex-shrink: 0; }
.kwIIfV { display: flex; align-items: center; gap: 4px; }
.kwIIfV > * { flex-shrink: 0; }
.kwIIfT { display: flex; align-items: center; gap: 6px; }
.kwIIfT > * { flex-shrink: 0; }
.cQwTpC { display: flex; gap: 4px; }
.cQwTpC > * { flex-shrink: 0; }
.jdkitw { font-family: Inter, sans-serif; color: rgb(31, 33, 36); font-size: 12px; line-height: 18px; font-weight: 500; }
.izqoep { appearance: none; outline: none; cursor: pointer; padding: 0px; margin: 0px; border: 0px; background: none; }
.izqoep[data-state="open"] { background: rgb(222, 225, 229); border-radius: 6px; }
.izqoep[data-state="open"] { border-radius: 50%; background: rgb(232, 238, 252); color: rgb(30, 13, 255) !important; }
.khQtOO { height: 100%; width: auto; border-left: 1px solid rgb(222, 225, 229); }
.gYBqwn { height: 32px; width: auto; border-left: 1px solid rgb(222, 225, 229); }
.deOvKO { position: relative; display: flex; }
.bMEDys { width: 639px; height: 1017px; display: none; box-shadow: rgba(0, 0, 0, 0.2) 0px 0px 20px 0px; position: absolute; left: 0px; bottom: 0px; z-index: 99999; }
.iGHqka { position: absolute; z-index: 100000; background-image: linear-gradient(90deg, rgb(29, 28, 255), rgb(29, 28, 255)), linear-gradient(rgb(29, 28, 255), rgb(29, 28, 255)), linear-gradient(90deg, rgb(29, 28, 255), rgb(29, 28, 255)), linear-gradient(rgb(29, 28, 255), rgb(29, 28, 255)); background-position: center top, 100% center, center bottom, 0px center; background-repeat: repeat-x, repeat-y, repeat-x, repeat-y; background-size: 12px 1px, 1px 12px, 12px 1px, 1px 12px; contain: strict; margin: -1px; padding: 1px; pointer-events: none; }
.jIqOHs { position: relative; top: 0px; left: 0px; overflow: hidden; width: 639px; height: 1017px; transform: scale(1, 1); }
.jIqOHs .remove-watermark-button { position: absolute; right: 4px; top: 4px; }
.cpiIz { transform: scale(1); transform-origin: 0px 0px; width: 639px; height: 1017px; }
.cpiIz.block-cloned-wrapper { pointer-events: none; }
.hWFbsJ { transform: scale(0.424248); transform-origin: 0px 0px; width: 639px; height: 1017px; }
.hWFbsJ.block-cloned-wrapper { pointer-events: none; }
.farCic { display: flex; width: 639px; height: 1017px; position: relative; overflow: hidden; background-repeat: no-repeat; background-size: 100% 100%; }
.jBwhuq { width: 100%; display: flex; justify-content: space-between; gap: 4px; pointer-events: all; opacity: 1; transition: opacity 0.2s linear; margin: 0px 0px 8px; }
.iUlIPQ { width: fit-content; display: flex; align-items: center; font-family: Inter; font-size: 12px; font-style: normal; font-weight: 500; line-height: 18px; }
.kObxSx { width: fit-content; display: flex; justify-content: flex-end; align-items: center; gap: 4px; }
.gccpAn { width: 100%; padding: 4px; height: calc(100% - 16px); position: relative; overflow: auto; scrollbar-width: thin; scrollbar-color: rgb(136, 136, 136) rgb(241, 241, 241); }
.gccpAn::-webkit-scrollbar { width: 4px; }
.gccpAn::-webkit-scrollbar-track { background: rgb(241, 241, 241); }
.gccpAn::-webkit-scrollbar-thumb { background-color: rgb(136, 136, 136); border-radius: 10px; }
.cfBLut { width: 639px; height: 1017px; background-color: rgb(255, 255, 255); display: block; margin-bottom: 12px; }
.cfBLym { width: 639px; height: 1017px; background-color: rgb(255, 255, 255); display: block; margin-bottom: 48px; }
.kkRAMC { width: 271.094px; height: 431.46px; background-color: rgb(255, 255, 255); display: block; margin-bottom: 12px; }
.kkRASR { width: 271.094px; height: 431.46px; background-color: rgb(255, 255, 255); display: block; margin-bottom: 48px; }
.kjQHpT { position: absolute; top: 552.5px; left: -2px; transform: translate(-100%, -50%); }
.LAMgk { position: absolute; top: 259.729px; left: 107.948px; transform: translate(-100%, -50%); }
.iAkkIh { height: calc(100% - var(--t-h-graphic-top-toolbar, 60px)); display: flex; flex-direction: column; overflow: visible; position: relative; margin-right: auto; margin-bottom: auto; margin-left: auto; padding-bottom: 12px; margin-top: 12px !important; }
.clWzKf { display: flex; position: relative; margin: auto; height: 100%; flex-direction: column; justify-content: center; align-items: center; pointer-events: auto; }
.moveable-control-box { z-index: 20000000 !important; }
.moveable-control-box .moveable-line { background: rgb(30, 13, 255) !important; }
.moveable-control-box .moveable-direction { background: rgb(30, 13, 255) !important; }
.moveable-control-box[data-able-groupable="true"] > .moveable-line { border: 1px dashed rgb(214, 214, 214) !important; background: none !important; }
img { max-width: unset; }
.moveable-control { width: 12px !important; height: 12px !important; margin-top: -6px !important; margin-left: -6px !important; border: 1px solid rgb(30, 13, 255) !important; }
.moveable-control.moveable-origin, .moveable-rotation .moveable-rotation-line { display: none !important; }
.moveable-control-box .moveable-rotation .moveable-rotation-control { background: rgb(29, 28, 255) !important; border: 1px solid rgb(255, 255, 255) !important; }
.moveable-rotation .moveable-rotation-control { display: flex; justify-content: center; align-items: center; width: 24px !important; height: 24px !important; border: none !important; box-shadow: rgba(31, 33, 36, 0.12) 0px 2px 4px 0px !important; transform: rotate(165deg) !important; cursor: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAABYlAAAWJQFJUiTwAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAJXSURBVHgBtVW9UiJBEO4eNHYluNAbvKXKEN9gCS+Cyy47eAL1CcQnuPIJ8KILD59AzC6Ty6yCk7mLjGSNWXb8eljkV1xQvqphZnebb7p7er4m2jA4jZHW2iPaLscqLihSO/IupvhRsWrRoN80wIsbaJ2vYG4Z027NEx/omAc1JlvCo/eyC9RkyyeLOJRlWydFR3Pk+/kjy9ENyL+xpRYznbCNcv+6HZYBwkO29gvmHzAPwHOzt+9/n4vgY863zHxh7trVMbl/ai3V8NmApGpMp0lLIJESR3WLjSQbcKSIrIUugllj8WJITn/Y9g9fIxcYc2tMt1NEpGd4LMRq+zkSNU2er8PoGAM5jYKRF2kBZ2oWKUPUFa39Y3nnUoRaajgLS2Ux+G/aFVoTUnGWt7qOHGemRsRDcnv+FvJhFCZEBs7JVV0mGEbwDDbT5hbGXF1UfsuQRNGT4lGuzCyI3XDRTAyGF/2VzmEUhTiLYglS3eR1sJfzGyAvKdowNrYBiEWzwqkNoEsFeifgCAv4aalJcqcn2q/RG4FLFmDycAaXU4eMku3JLBdk1Vs8tUHOvxJdGl+0BImWeLHaOqU1IfLvyEVAgczkxzB8+L27mw2w/LqTzdJj7+GaVkCS5p9w9R5CWQ2BzKyR5324Rihl5K68yiZafypbpl+yxuX9bMzdrVsvNj7QlgdXqAXteoKiM/O3fbHY1kezIUlpgCHSUpyUFl7ulV9L/iyQQ0dnG+uVSMHQCXd+TaKoOtufX5UK161UJGpbSjrWGNAvpvgSNI00jSkVdIK09k9Hnh6sWd2itwAAAABJRU5ErkJggg==") 12 12, auto !important; }
.moveable-rotation .moveable-rotation-control::before { content: ""; display: block; width: 12px; height: 12px; background: url("https://editors-cdn.template.net/Group.svg-77ce6ab3-ccb7-40a4-a8c0-e53c44524f6e.svg") 0% 0% / contain; }
.moveable-line.moveable-horizontal.moveable-bold { height: 1px !important; }
.moveable-line.moveable-vertical.moveable-bold { width: 1px !important; }
.moveable-control-box .moveable-direction.moveable-control[data-direction="w"], .moveable-control-box .moveable-direction.moveable-control[data-direction="e"] { width: 12px !important; height: 24px !important; border: 1px solid rgb(30, 13, 255) !important; border-radius: 10px !important; margin-left: -6px !important; margin-top: -12px !important; }
.moveable-control-box .moveable-direction.moveable-control[data-direction="n"], .moveable-control-box .moveable-direction.moveable-control[data-direction="s"] { width: 24px !important; height: 12px !important; border: 1px solid rgb(30, 13, 255) !important; border-radius: 10px !important; margin-left: -12px !important; margin-top: -6px !important; }
.moveable-guideline-group .moveable-size-value { background-color: rgb(25, 11, 212) !important; color: rgb(255, 255, 255) !important; border-radius: 99em !important; padding: 2px 4px !important; font-size: 10px !important; font-family: Arial, Helvetica, sans-serif !important; }
.moveable-line.moveable-dashed.moveable-horizontal, .moveable-line.moveable-dashed.moveable-vertical { background: none !important; border-color: rgb(25, 11, 212) !important; }
.moveable-control-box .moveable-control { background-color: rgb(255, 255, 255) !important; }
.moveable-control-box .moveable-control[data-direction="n"], .moveable-control-box .moveable-control[data-direction="s"] { height: 6px !important; width: 18px !important; border-radius: 3px !important; margin-left: -9px !important; margin-top: -3px !important; }
.moveable-control-box .moveable-control[data-direction="w"], .moveable-control-box .moveable-control[data-direction="e"] { height: 18px !important; width: 6px !important; border-radius: 3px !important; margin-top: -9px !important; margin-left: -3px !important; }
.fRRjQN { display: flex; gap: 8px; align-items: flex-start; }
.iJPPdc { width: 20px; font-weight: 600; font-size: 12px; text-align: right; color: rgb(0, 0, 0); flex-shrink: 0; }
.bIieNS { width: 20px; font-weight: 600; font-size: 12px; text-align: right; color: rgb(130, 137, 148); flex-shrink: 0; }
.bmsjKB { position: relative; border: 1px solid rgb(30, 13, 255); border-radius: 4px; padding: 2px; }
.hDIHDL { position: relative; border: 1px solid rgb(210, 214, 219); border-radius: 4px; padding: 2px; }
.leChZu { width: 58px; height: 92.3099px; }
.injqXy { height: 100%; position: relative; }
.hJZpNV { overflow: hidden auto; display: flex; flex-direction: column; align-items: flex-end; gap: 8px; max-height: var(--t-graphic-thumb-height, calc(100% - 46px)); }
.kMFyGM { width: 66px; height: 40px; float: right; display: flex; padding: 8px 0px; flex-direction: column; gap: 4px; justify-content: center; align-items: center; background-color: rgb(233, 238, 243); border-radius: 4px; margin: 6px 0px 0px; cursor: pointer; }
.kAThBf, .kAThBf [data-rbd-droppable-context-id] { height: 100%; }
.dXWiAR { width: 100%; height: 48px; background: rgb(255, 255, 255); }
.fvkPSj .MuiTooltip-tooltip { max-width: 240px; background-color: rgb(34, 43, 69); padding: 7px 16px; font-size: 12px; line-height: 17px; border-radius: 8px; box-shadow: rgba(31, 40, 61, 0.1) 2px 12px 16px 0px; }
.fvkPSj .MuiTooltip-arrow { color: rgb(34, 43, 69); }
.kTpsuN { width: 16px; height: 16px; display: flex; justify-content: center; align-items: center; border-radius: 50%; background-color: rgb(31, 33, 36); }
@media (max-width: 768px) {
  .kTpsuN { position: absolute; top: -6px; right: -6px; }
}
.jOWHED { position: relative; }
.bBgLLy { overflow: auto hidden; scroll-behavior: smooth; scrollbar-width: none !important; }
.bBgLLy::-webkit-scrollbar { display: none !important; }
.fWQGYx { cursor: pointer; user-select: none; display: flex; align-items: center; border: 1px solid rgb(31, 33, 36); min-height: 24px; min-width: 24px; padding: 8px; border-radius: 99em; opacity: 1; pointer-events: auto; color: rgb(0, 0, 0); }
@media screen and (min-width: 1240px) {
  .fWQGYx:hover { background-color: rgba(30, 90, 225, 0.1); border-color: rgb(207, 214, 221); color: rgb(30, 13, 255); }
}
.jFUCd { font-family: Inter; box-sizing: border-box; height: 100%; overflow: auto hidden; max-width: 680px; scroll-behavior: smooth; scrollbar-width: none !important; }
.jFUCd::-webkit-scrollbar { display: none !important; }
.jFUCd * { box-sizing: border-box; }
.joGFGv { margin: auto; width: max-content; height: var(--t-h-graphic-top-toolbar, auto); }
.BwrMB { z-index: 1; background: rgb(255, 255, 255); padding: 6px 12px; display: flex; align-items: center; border: 1px solid rgb(207, 214, 221); border-radius: 8px; height: 100%; width: max-content; position: sticky; overflow-x: auto; scroll-behavior: smooth; scrollbar-width: none !important; }
.BwrMB::-webkit-scrollbar { display: none !important; }
.gvBUzB { position: relative; display: flex; pointer-events: unset; }
.fJbABa { position: relative; display: flex; pointer-events: none; }
.eevkfL { height: 32px; padding: 0px 16px; display: flex; justify-content: center; align-items: center; gap: 8px; border-radius: 100px; background: rgb(30, 13, 255); color: rgb(255, 255, 255); font-size: 12px; line-height: 1.5; font-weight: 500; cursor: pointer; }
.eevkfL:hover { background: rgb(122, 109, 255); }
.eevkfL:active { background: rgb(16, 6, 183); }
.gXwZah { height: 32px; padding: 0px 16px; display: flex; justify-content: center; align-items: center; gap: 8px; border-radius: 100px; color: rgb(255, 255, 255); font-size: 12px; line-height: 1.5; font-weight: 500; cursor: pointer; background: rgb(16, 6, 183); }
.gXwZah:hover { background: rgb(122, 109, 255); }
.gXwZah:active { background: rgb(16, 6, 183); }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-Regular.ttf") format("truetype"); font-weight: 400; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-Medium.ttf") format("truetype"); font-weight: 500; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-SemiBold.ttf") format("truetype"); font-weight: 600; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-Bold.ttf") format("truetype"); font-weight: 700; font-display: swap; }
@font-face { font-family: Epilogue; src: url("https://editors-cdn.template.net/font-family/epilogue/Epilogue-ExtraBold.ttf") format("truetype"); font-weight: 800; font-display: swap; }
@font-face { font-family: "Brush Script MT"; src: url("https://editors-cdn.template.net/font-family/brush-script-mt/Brush-Script-MT.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Roboto; src: url("https://editors-cdn.template.net/font-family/roboto/Roboto.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Times; src: url("https://editors-cdn.template.net/font-family/times/Times.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Arial; src: url("https://editors-cdn.template.net/font-family/arial/Arial.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Verdana; src: url("https://editors-cdn.template.net/font-family/verdana/Verdana-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Verdana; src: url("https://editors-cdn.template.net/font-family/verdana/Verdana-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Verdana; src: url("https://editors-cdn.template.net/font-family/verdana/Verdana.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Tahoma; src: url("https://editors-cdn.template.net/font-family/tahoma/Tahoma-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Tahoma; src: url("https://editors-cdn.template.net/font-family/tahoma/Tahoma.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Trebuchet MS"; src: url("https://editors-cdn.template.net/font-family/trebuchet-ms/Trebuchet-MS-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: "Trebuchet MS"; src: url("https://editors-cdn.template.net/font-family/trebuchet-ms/Trebuchet-MS.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: "Times New Roman"; src: url("https://editors-cdn.template.net/font-family/times-new-roman/Times-New-Roman-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Georgia; src: url("https://editors-cdn.template.net/font-family/georgia/Georgia-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Garamond; src: url("https://editors-cdn.template.net/font-family/garamond/Garamond.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Courier New"; src: url("https://editors-cdn.template.net/font-family/courier-new/Courier-New.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri-Bold-Italic.ttf") format("truetype"); font-weight: bold; font-style: italic; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: Calibri; src: url("https://editors-cdn.template.net/font-family/calibri/Calibri-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: "Century Gothic"; src: url("https://editors-cdn.template.net/font-family/century-gothic/Century-Gothic.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Century Gothic"; src: url("https://editors-cdn.template.net/font-family/century-gothic/Century-Gothic-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman-Bold-Italic.ttf") format("truetype"); font-weight: 700; font-style: italic; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman-Italic.ttf") format("truetype"); font-weight: 400; font-style: italic; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman.ttf") format("truetype"); font-weight: 400; font-style: normal; }
@font-face { font-family: Bookman; src: url("https://editors-cdn.template.net/font-family/bookman/Bookman-Bold.ttf") format("truetype"); font-weight: 700; font-style: normal; }
@font-face { font-family: "Avenir Next"; src: url("https://editors-cdn.template.net/font-family/avenir-next/Avenir-Next-Bold.ttf") format("truetype"); font-weight: bold; font-style: normal; }
@font-face { font-family: "Avenir Next"; src: url("https://editors-cdn.template.net/font-family/avenir-next/Avenir-Next-Italic.ttf") format("truetype"); font-weight: normal; font-style: italic; }
@font-face { font-family: "Avenir Next"; src: url("https://editors-cdn.template.net/font-family/avenir-next/Avenir-Next.ttf") format("truetype"); font-weight: normal; font-style: normal; }
@font-face { font-family: "Sifonn Basic Outline"; font-display: swap; src: local("Sifonn Basic Outline"), url("https://editors-cdn.template.net/font-family/SIFONN_BASIC_OUTLINE.otf") format("opentype"); }
@font-face { font-family: "Brittany Signature"; font-display: swap; src: local("Brittany Signature"), url("https://editors-cdn.template.net/font-family/BrittanySignature.ttf") format("truetype"); }
@font-face { font-family: "Montagu Slab"; font-display: swap; src: local("Montagu Slab"), url("https://editors-cdn.template.net/font-family/MontaguSlab-Regular.ttf") format("truetype"); }
@font-face { font-family: "Montagu Slab"; font-display: swap; font-weight: bold; src: local("Montagu Slab"), url("https://editors-cdn.template.net/font-family/MontaguSlab-Bold.ttf") format("truetype"); }
@font-face { font-family: "Zen Dots"; font-display: swap; src: local("Zen Dots"), url("https://editors-cdn.template.net/font-family/ZenDots-Regular.woff2") format("truetype"); }
@font-face { font-family: Teresa; font-display: swap; font-weight: bold; src: local("Teresa Bold"), url("https://editors-cdn.template.net/font-family/Teresa-Bold.ttf") format("truetype"); }
@font-face { font-family: Teresa; font-display: swap; src: local("Teresa Semi Bold"), url("https://editors-cdn.template.net/font-family/Teresa-Semibold.ttf") format("truetype"); }
@font-face { font-family: Steppe; font-display: swap; src: local("Steppe"), url("https://editors-cdn.template.net/font-family/Steppe.ttf") format("truetype"); }
@font-face { font-family: "South Town"; font-display: swap; src: local("South Town"), url("https://editors-cdn.template.net/font-family/SouthTown.otf") format("truetype"); }
@font-face { font-family: Sometimes; font-display: swap; font-weight: bold; src: local("Sometimes"), url("https://editors-cdn.template.net/font-family/SometimesBold.otf") format("truetype"); }
@font-face { font-family: Sometimes; font-display: swap; src: local("Sometimes"), url("https://editors-cdn.template.net/font-family/Sometimes.otf") format("truetype"); }
@font-face { font-family: Blackbird; font-display: swap; src: local("Blackbird"), url("https://editors-cdn.template.net/font-family/blackbird.otf") format("truetype"); }
@font-face { font-family: Now; font-display: swap; src: local("Now"), url("https://editors-cdn.template.net/font-family/now.regular.otf") format("truetype"); }
@font-face { font-family: Now; font-display: swap; src: local("Now Bold"), url("https://editors-cdn.template.net/font-family/now.bold.otf") format("truetype"); }
@font-face { font-family: Norwester; font-display: swap; src: local("Norwester"), url("https://editors-cdn.template.net/font-family/norwester.otf") format("truetype"); }
@font-face { font-family: Moniqa; font-display: swap; src: local("Moniqa"), url("https://editors-cdn.template.net/font-family/Moniqa.ttf") format("truetype"); }
@font-face { font-family: Lovelo; font-display: swap; src: local("Lovelo"), url("https://editors-cdn.template.net/font-family/Lovelo.otf") format("truetype"); }
@font-face { font-family: Lovelo; font-display: swap; src: local("Lovelo Bold"), url("https://editors-cdn.template.net/font-family/LoveloBold.otf") format("truetype"); }
@font-face { font-family: "League Spartan"; font-display: swap; font-weight: bold; src: local("Lovelo Bold"), url("https://editors-cdn.template.net/font-family/LeagueSpartan-Bold.otf") format("truetype"); }
@font-face { font-family: "La Clef"; font-display: swap; src: local("La Clef"), url("https://editors-cdn.template.net/font-family/LaClef-Regular.otf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; src: local("Kollektif"), url("https://editors-cdn.template.net/font-family/Kollektif.ttf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; font-weight: bold; src: local("Kollektif Bold"), url("https://editors-cdn.template.net/font-family/Kollektif-Bold.ttf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; font-weight: bold; font-style: italic; src: local("Kollektif Bold Italic"), url("https://editors-cdn.template.net/font-family/Kollektif-BoldItalic.ttf") format("truetype"); }
@font-face { font-family: Kollektif; font-display: swap; font-style: italic; src: local("Kollektif Italic"), url("https://editors-cdn.template.net/font-family/Kollektif-Italic.ttf") format("truetype"); }
@font-face { font-family: Kioea; font-display: swap; src: local("Kioea"), url("https://editors-cdn.template.net/font-family/Kioea.ttf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; src: local("Haskoy"), url("https://editors-cdn.template.net/font-family/Haskoy-Regular.otf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; font-weight: bold; src: local("Haskoy Bold"), url("https://editors-cdn.template.net/font-family/Haskoy-Bold.otf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; font-weight: bold; font-style: italic; src: local("Haskoy Bold Italic"), url("https://editors-cdn.template.net/font-family/Haskoy-BoldItalic.otf") format("truetype"); }
@font-face { font-family: Haskoy; font-display: swap; font-style: italic; src: local("Haskoy Italic"), url("https://editors-cdn.template.net/font-family/Haskoy-Italic.otf") format("truetype"); }
@font-face { font-family: Gora; font-display: swap; src: local("Gora"), url("https://editors-cdn.template.net/font-family/Gora-Free.ttf") format("truetype"); }
@font-face { font-family: "Glacial Indifference"; font-display: swap; src: local("Glacial Indifference Regular"), url("https://editors-cdn.template.net/font-family/GlacialIndifference-Regular.otf") format("truetype"); }
@font-face { font-family: "Glacial Indifference"; font-display: swap; font-weight: bold; src: local("Glacial Indifference Bold"), url("https://editors-cdn.template.net/font-family/GlacialIndifference-Bold.otf") format("truetype"); }
@font-face { font-family: Genesys; font-display: swap; src: local("Genesys"), url("https://editors-cdn.template.net/font-family/Genesys.ttf") format("truetype"); }
@font-face { font-family: "Data Twenty"; font-display: swap; src: local("Data Twenty"), url("https://editors-cdn.template.net/font-family/DataTwenty.otf") format("truetype"); }
@font-face { font-family: "Blueberry Sans"; font-display: swap; src: local("Blueberry Sans"), url("https://editors-cdn.template.net/font-family/BlueberrySans-Regular.otf") format("truetype"); }
@font-face { font-family: "Blueberry Sans"; font-display: swap; font-weight: bold; src: local("Blueberry Sans Bold"), url("https://editors-cdn.template.net/font-family/BlueberrySans-Bold.otf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; src: local("Bitter Pro"), url("https://editors-cdn.template.net/font-family/BitterPro-Regular.ttf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; font-weight: bold; src: local("Bitter Pro Bold"), url("https://editors-cdn.template.net/font-family/BitterPro-Bold.ttf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; font-style: italic; src: local("Bitter Pro Italic"), url("https://editors-cdn.template.net/font-family/BitterPro-Italic.ttf") format("truetype"); }
@font-face { font-family: "Bitter Pro"; font-display: swap; font-weight: bold; font-style: italic; src: local("Bitter Pro Bold Italic"), url("https://editors-cdn.template.net/font-family/BitterPro-BoldItalic.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; font-weight: bold; font-style: italic; src: local("Barracuda Bold Italic"), url("https://editors-cdn.template.net/font-family/Barracuda-BoldItalic.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; src: local("Barracuda"), url("https://editors-cdn.template.net/font-family/BitterPro-Regular.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; font-weight: bold; src: local("Barracuda Bold"), url("https://editors-cdn.template.net/font-family/BitterPro-Bold.ttf") format("truetype"); }
@font-face { font-family: Barracuda; font-display: swap; font-style: italic; src: local("Barracuda Italic"), url("https://editors-cdn.template.net/font-family/BitterPro-Italic.ttf") format("truetype"); }
@font-face { font-family: "Aber Mono Bold"; font-display: swap; src: local("Aber Mono Bold"), url("https://editors-cdn.template.net/font-family/Aber-Mono-Bold.otf") format("truetype"); }
@font-face { font-family: "Aber Mono Light"; font-display: swap; src: local("Aber Mono Light"), url("https://editors-cdn.template.net/font-family/Aber-Mono-Light.otf") format("truetype"); }
@font-face { font-family: "Aber Mono Regular"; font-display: swap; src: local("Aber Mono Regular"), url("https://editors-cdn.template.net/font-family/Aber-Mono-Regular.otf") format("truetype"); }
@font-face { font-family: "Adventure Hollow"; font-display: swap; src: local("Adventure Hollow"), url("https://editors-cdn.template.net/font-family/AdventureHollow.otf") format("truetype"); }
@font-face { font-family: Adventure; font-display: swap; src: local("Adventure"), url("https://editors-cdn.template.net/font-family/Adventure.otf") format("truetype"); }
@font-face { font-family: "Bifocals Black Italic"; font-display: swap; src: local("Bifocals Black Italic"), url("https://editors-cdn.template.net/font-family/BifocalsBlackItalic.otf") format("truetype"); }
@font-face { font-family: "Bifocals Black"; font-display: swap; src: local("Bifocals Black"), url("https://editors-cdn.template.net/font-family/BifocalsBlack.otf") format("truetype"); }
@font-face { font-family: "Bifocals Italic"; font-display: swap; src: local("Bifocals Italic"), url("https://editors-cdn.template.net/font-family/BifocalsItalic.otf") format("truetype"); }
@font-face { font-family: Bifocals; font-display: swap; src: local("Bifocals"), url("https://editors-cdn.template.net/font-family/Bifocals.otf") format("truetype"); }
@font-face { font-family: "Casanova Font Free"; font-display: swap; src: local("Casanova Font Free"), url("https://editors-cdn.template.net/font-family/CasanovaFontFree.ttf") format("truetype"); }
@font-face { font-family: Droid; font-display: swap; src: local("Droid"), url("https://editors-cdn.template.net/font-family/Droid.otf") format("truetype"); }
@font-face { font-family: FirstFun; font-display: swap; src: local("FirstFun"), url("https://editors-cdn.template.net/font-family/FirstFun.otf") format("truetype"); }
@font-face { font-family: Galgo; font-display: swap; src: local("Galgo"), url("https://editors-cdn.template.net/font-family/Galgo.ttf") format("truetype"); }
@font-face { font-family: GarciaMarquez; font-display: swap; src: local("GarciaMarquez"), url("https://editors-cdn.template.net/font-family/GarciaMarquez.otf") format("truetype"); }
@font-face { font-family: "GarmentDistrict Regular"; font-display: swap; src: local("GarmentDistrict Regular"), url("https://editors-cdn.template.net/font-family/GarmentDistrict-Regular.otf") format("truetype"); }
@font-face { font-family: getaway; font-display: swap; src: local("getaway"), url("https://editors-cdn.template.net/font-family/getaway.otf") format("truetype"); }
@font-face { font-family: ilyas; font-display: swap; src: local("ilyas"), url("https://editors-cdn.template.net/font-family/ilyas.otf") format("truetype"); }
@font-face { font-family: "ImperialScript Regular"; font-display: swap; src: local("ImperialScript Regular"), url("https://editors-cdn.template.net/font-family/ImperialScript-Regular.ttf") format("truetype"); }
@font-face { font-family: Jasper; font-display: swap; src: local("Jasper"), url("https://editors-cdn.template.net/font-family/Jasper.otf") format("truetype"); }
@font-face { font-family: KOGOK; font-display: swap; src: local("KOGOK"), url("https://editors-cdn.template.net/font-family/KOGOK.otf") format("truetype"); }
@font-face { font-family: Males; font-display: swap; src: local("Males"), url("https://editors-cdn.template.net/font-family/Males.ttf") format("truetype"); }
@font-face { font-family: "MeaCulpa Regular"; font-display: swap; src: local("MeaCulpa Regular"), url("https://editors-cdn.template.net/font-family/MeaCulpa-Regular.ttf") format("truetype"); }
@font-face { font-family: "Mohaw Regular"; font-display: swap; src: local("Mohaw Regular"), url("https://editors-cdn.template.net/font-family/Mohaw-Regular.otf") format("truetype"); }
@font-face { font-family: "MuskegonCFSemiBold SemiBold"; font-display: swap; src: local("MuskegonCFSemiBold SemiBold"), url("https://editors-cdn.template.net/font-family/MuskegonCFSemiBold-SemiBold.otf") format("truetype"); }
@font-face { font-family: "NeutralFace Bold"; font-display: swap; src: local("NeutralFace Bold"), url("https://editors-cdn.template.net/font-family/NeutralFace-Bold.otf") format("truetype"); }
@font-face { font-family: NeutralFace; font-display: swap; src: local("NeutralFace"), url("https://editors-cdn.template.net/font-family/NeutralFace.otf") format("truetype"); }
@font-face { font-family: "Nocturne Rough"; font-display: swap; src: local("Nocturne Rough"), url("https://editors-cdn.template.net/font-family/Nocturne-Rough.otf") format("truetype"); }
@font-face { font-family: Nocturne; font-display: swap; src: local("Nocturne"), url("https://editors-cdn.template.net/font-family/Nocturne.ttf") format("truetype"); }
@font-face { font-family: NocturneRough; font-display: swap; src: local("NocturneRough"), url("https://editors-cdn.template.net/font-family/NocturneRough.ttf") format("truetype"); }
@font-face { font-family: "Praise Regular"; font-display: swap; src: local("Praise Regular"), url("https://editors-cdn.template.net/font-family/Praise-Regular.ttf") format("truetype"); }
@font-face { font-family: "Protomo Outline"; font-display: swap; src: local("Protomo Outline"), url("https://editors-cdn.template.net/font-family/Protomo-Outline.otf") format("truetype"); }
@font-face { font-family: Protomo; font-display: swap; src: local("Protomo"), url("https://editors-cdn.template.net/font-family/Protomo.otf") format("truetype"); }
@font-face { font-family: Sesenta; font-display: swap; src: local("Sesenta"), url("https://editors-cdn.template.net/font-family/Sesenta.otf") format("truetype"); }
@font-face { font-family: "Stay Classy SLDT"; font-display: swap; src: local("Stay Classy SLDT"), url("https://editors-cdn.template.net/font-family/StayClassySLDT.ttf") format("truetype"); }
@font-face { font-family: "Qanaya Regular"; font-display: swap; font-style: italic; src: local("Qanaya Regular"), url("https://editors-cdn.template.net/font-family/Qanaya-Regular.otf") format("truetype"); }
@font-face { font-family: "Qanaya Regular"; font-display: swap; font-style: italic; src: local("Qanaya Regular"), url("https://editors-cdn.template.net/font-family/Qanaya-Round.otf") format("truetype"); }
@font-face { font-family: "Brittany Signature"; font-display: swap; src: local("Brittany Signature"), url("https://editors-cdn.template.net/font-family/BrittanySignature.ttf") format("truetype"); }
#ge-panel-setting .offcanvas-overlay { z-index: 9999 !important; }
@keyframes FADE { 
  0% { opacity: 0; }
  100% { opacity: 1; }
}
#graphic-editor-canvas { font-family: Inter; color: rgb(0, 0, 0); }
#graphic-editor-canvas * { box-sizing: border-box; scrollbar-width: thin; scrollbar-color: rgb(207, 214, 221) rgb(244, 246, 249); user-select: none; -webkit-font-smoothing: antialiased !important; }
#graphic-editor-canvas ::-webkit-scrollbar { height: 3px; width: 3px; }
#graphic-editor-canvas ::-webkit-scrollbar-track { border-radius: 0px; background-color: transparent; }
#graphic-editor-canvas ::-webkit-scrollbar-track:hover { background-color: transparent; }
#graphic-editor-canvas ::-webkit-scrollbar-track:active { background-color: transparent; }
#graphic-editor-canvas ::-webkit-scrollbar-thumb { border-radius: 3px; background-color: rgb(248, 249, 250); }
#graphic-editor-canvas ::-webkit-scrollbar-thumb:hover { background-color: rgb(248, 249, 250); }
#graphic-editor-canvas ::-webkit-scrollbar-thumb:active { background-color: rgb(248, 249, 250); }
[role="tooltip"], .MuiPopover-root { z-index: 1999999998 !important; }
[data-radix-popper-content-wrapper], .MuiPopover-root { z-index: 1999999998 !important; }
.cursor-rotation * { cursor: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAABYlAAAWJQFJUiTwAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAJXSURBVHgBtVW9UiJBEO4eNHYluNAbvKXKEN9gCS+Cyy47eAL1CcQnuPIJ8KILD59AzC6Ty6yCk7mLjGSNWXb8eljkV1xQvqphZnebb7p7er4m2jA4jZHW2iPaLscqLihSO/IupvhRsWrRoN80wIsbaJ2vYG4Z027NEx/omAc1JlvCo/eyC9RkyyeLOJRlWydFR3Pk+/kjy9ENyL+xpRYznbCNcv+6HZYBwkO29gvmHzAPwHOzt+9/n4vgY863zHxh7trVMbl/ai3V8NmApGpMp0lLIJESR3WLjSQbcKSIrIUugllj8WJITn/Y9g9fIxcYc2tMt1NEpGd4LMRq+zkSNU2er8PoGAM5jYKRF2kBZ2oWKUPUFa39Y3nnUoRaajgLS2Ux+G/aFVoTUnGWt7qOHGemRsRDcnv+FvJhFCZEBs7JVV0mGEbwDDbT5hbGXF1UfsuQRNGT4lGuzCyI3XDRTAyGF/2VzmEUhTiLYglS3eR1sJfzGyAvKdowNrYBiEWzwqkNoEsFeifgCAv4aalJcqcn2q/RG4FLFmDycAaXU4eMku3JLBdk1Vs8tUHOvxJdGl+0BImWeLHaOqU1IfLvyEVAgczkxzB8+L27mw2w/LqTzdJj7+GaVkCS5p9w9R5CWQ2BzKyR5324Rihl5K68yiZafypbpl+yxuX9bMzdrVsvNj7QlgdXqAXteoKiM/O3fbHY1kezIUlpgCHSUpyUFl7ulV9L/iyQQ0dnG+uVSMHQCXd+TaKoOtufX5UK161UJGpbSjrWGNAvpvgSNI00jSkVdIK09k9Hnh6sWd2itwAAAABJRU5ErkJggg==") 12 12, auto !important; }
@keyframes cqkDSr { 
  100% { transform: rotate(360deg); }
}
</style>
<style data-styled="true">
.diFgWt { --t-btn-color: var(--t-neutral-900); --t-btn-hover-color: var(--t-btn-color); --t-btn-active-color: var(--t-btn-color); --t-btn-border-color: transparent; --t-btn-border-hover-color: var(--t-btn-border-color); --t-btn-border-active-color: var(--t-btn-border-hover-color); --t-btn-bg-color: transparent; --t-btn-bg-hover-color: var(--t-mono-5); --t-btn-bg-active-color: var(--t-mono-10); --t-btn-focus-shadow: var(--t-neutral-200); --t-btn-padding-x: 0.75rem; --t-btn-padding-y: 0.25rem; border: 1px solid transparent; color: var(--t-btn-color); background-color: var(--t-btn-bg-color); padding: var(--t-btn-padding-y) var(--t-btn-padding-x); border-radius: 0.25rem; font-size: 0.875rem; font-family: inherit; line-height: 1.375rem; display: inline-flex; white-space: nowrap; gap: 0.25rem; align-items: center; cursor: pointer; user-select: none; }
.diFgWt.btn-xs { --t-btn-padding-x: 0.5rem; --t-btn-padding-y: 0.25rem; font-size: 0.75rem; line-height: 0.875rem; }
.diFgWt.btn-sm { --t-btn-padding-x: 0.5rem; --t-btn-padding-y: 0.25rem; line-height: 1.125rem; }
.diFgWt.btn-lg { --t-btn-padding-x: 0.75rem; --t-btn-padding-y: 0.375rem; font-size: 1rem; line-height: 1.375rem; gap: 0.5rem; border-radius: 0.5rem; }
.diFgWt.btn-xl { --t-btn-padding-x: 1rem; --t-btn-padding-y: 0.375rem; font-size: 1rem; line-height: 1.625rem; gap: 0.5rem; border-radius: 0.5rem; }
.diFgWt.btn-2xl { --t-btn-padding-x: 1.25rem; --t-btn-padding-y: 0.625rem; font-size: 1.25rem; line-height: 1.625rem; gap: 0.5rem; border-radius: 0.5rem; }
.diFgWt.btn-3xl { --t-btn-padding-x: 1.75rem; --t-btn-padding-y: 0.75rem; font-size: 1.25rem; line-height: 1.875rem; gap: 0.5rem; border-radius: 0.5rem; }
.diFgWt.start { justify-content: start; }
.diFgWt.center { justify-content: center; }
.diFgWt.end { justify-content: end; }
.diFgWt.rounded { border-radius: 50rem !important; }
.diFgWt.rounded:not(.icon) { padding-left: calc(var(--t-btn-padding-x) + 0.25rem); padding-right: calc(var(--t-btn-padding-x) + 0.25rem); }
.diFgWt.icon { --t-btn-padding-x: 0.25rem; }
.diFgWt.icon.btn-xs { --t-btn-padding-x: 0.25rem; }
.diFgWt.icon.btn-sm { --t-btn-padding-x: 0.25rem; }
.diFgWt.icon.btn-lg { --t-btn-padding-x: 0.375rem; }
.diFgWt.icon.btn-xl { --t-btn-padding-x: 0.375rem; }
.diFgWt.icon.btn-2xl { --t-btn-padding-x: 0.625rem; }
.diFgWt.icon.btn-3xl { --t-btn-padding-x: 0.75rem; }
.diFgWt.outlined, .diFgWt:focus-visible { border-color: var(--t-btn-border-color); outline: none; }
.diFgWt:hover:not(:disabled) { color: var(--t-btn-hover-color); border-color: var(--t-btn-border-hover-color); background-color: var(--t-btn-bg-hover-color); }
.diFgWt:focus-visible:not(:disabled) { box-shadow: 0 0 0 2px var(--t-btn-focus-shadow); }
.diFgWt:active:not(:disabled), .diFgWt.active:not(:disabled) { color: var(--t-btn-active-color); border-color: var(--t-btn-border-active-color); background-color: var(--t-btn-bg-active-color); }
.diFgWt:disabled { --t-btn-color: var(--t-neutral-400); cursor: not-allowed; }
.diFgWt:disabled.outlined { --t-btn-border-color: var(--t-neutral-400); }
.diFgWt[readonly] { cursor: not-allowed !important; pointer-events: none !important; }
.diFgWt.outlined { --t-btn-active-color: var(--t-neutral-0); --t-btn-border-color: var(--t-neutral-900); --t-btn-bg-hover-color: var(--t-mono-5); --t-btn-bg-active-color: var(--t-neutral-900); }
.diFgWt.light { --t-btn-bg-color: var(--t-neutral-200); --t-btn-bg-hover-color: var(--t-neutral-300); --t-btn-active-color: var(--t-neutral-0); --t-btn-bg-active-color: var(--t-neutral-400); }
.diFgWt.light.outlined { --t-btn-border-color: var(--t-neutral-300); --t-btn-bg-color: #fff; --t-btn-color: var(--t-neutral-900); --t-btn-bg-hover-color: var(--t-neutral-100); --t-btn-hover-color: var(--t-neutral-900); --t-btn-border-active-color: var(--t-primary-300); --t-btn-active-color: var(--t-primary-500); --t-btn-bg-active-color: var(--t-primary-50); }
.diFgWt.light.outlined:disabled { --t-btn-bg-hover-color: var(--t-neutral-200); }
.diFgWt.dark { --t-btn-color: #fff; --t-btn-bg-color: var(--t-neutral-900); --t-btn-bg-hover-color: var(--t-neutral-700); --t-btn-bg-active-color: var(--t-neutral-900); }
.diFgWt.dark.outlined { --t-btn-color: var(--t-neutral-900); --t-btn-active-color: #fff; --t-btn-border-color: var(--t-neutral-900); --t-btn-border-active-color: var(--t-neutral-900); --t-btn-bg-color: #fff; --t-btn-bg-hover-color: var(--t-neutral-200); }
.diFgWt.dark:disabled { --t-btn-bg-color: var(--t-neutral-200); --t-btn-bg-hover-color: var(--t-neutral-200); --t-btn-bg-active-color: var(--t-neutral-200); }
.diFgWt.dark:disabled.outlined { opacity: 0.35; }
.diFgWt.link { --t-btn-bg-color: transparent; --t-btn-bg-hover-color: transparent; --t-btn-bg-active-color: transparent; --t-btn-color: var(--t-neutral-400); --t-btn-hover-color: var(--t-neutral-900); --t-btn-active-color: var(--t-neutral-900); text-decoration: underline; }
.diFgWt.link-danger { --t-btn-bg-color: transparent; --t-btn-bg-hover-color: transparent; --t-btn-bg-active-color: transparent; --t-btn-hover-color: var(--t-danger); --t-btn-active-color: var(--t-danger-700); text-decoration: underline; }
.diFgWt.primary { --t-btn-color: #fff; --t-btn-bg-color: var(--t-primary); --t-btn-bg-hover-color: var(--t-primary-300); --t-btn-bg-active-color: var(--t-primary-700); --t-btn-focus-shadow: var(--t-primary-100); }
.diFgWt.primary.outlined { --t-btn-color: var(--t-primary); --t-btn-active-color: #fff; --t-btn-border-color: var(--t-primary); --t-btn-border-active-color: var(--t-primary-700); --t-btn-bg-color: #fff; --t-btn-bg-hover-color: var(--t-primary-100); }
.diFgWt.primary:disabled { --t-btn-bg-color: var(--t-primary-100); --t-btn-bg-hover-color: var(--t-primary-100); --t-btn-bg-active-color: var(--t-primary-100); }
.diFgWt.primary:disabled.outlined { opacity: 0.35; }
.diFgWt.secondary { --t-btn-color: #fff; --t-btn-bg-color: var(--t-secondary-500); --t-btn-bg-hover-color: var(--t-secondary-700); --t-btn-bg-active-color: var(--t-secondary-900); }
.diFgWt.secondary.outlined { --t-btn-color: var(--t-secondary-500); --t-btn-active-color: #fff; --t-btn-border-color: var(--t-secondary-700); --t-btn-border-active-color: var(--t-secondary-700); --t-btn-bg-color: #fff; --t-btn-bg-hover-color: var(--t-secondary-200); }
.diFgWt.secondary:disabled { --t-btn-bg-color: var(--t-secondary-200); --t-btn-bg-hover-color: var(--t-secondary-200); --t-btn-bg-active-color: var(--t-secondary-200); }
.diFgWt.secondary:disabled.outlined { opacity: 0.35; }
.diFgWt.success { --t-btn-color: #fff; --t-btn-bg-color: var(--t-success); --t-btn-bg-hover-color: var(--t-success-300); --t-btn-bg-active-color: var(--t-success-700); --t-btn-focus-shadow: var(--t-success-100); }
.diFgWt.success.outlined { --t-btn-color: var(--t-success); --t-btn-active-color: #fff; --t-btn-border-color: var(--t-success); --t-btn-border-active-color: var(--t-success-700); --t-btn-bg-color: #fff; --t-btn-bg-hover-color: var(--t-success-100); }
.diFgWt.success:disabled { --t-btn-bg-color: var(--t-success-100); --t-btn-bg-hover-color: var(--t-success-100); --t-btn-bg-active-color: var(--t-success-100); }
.diFgWt.success:disabled.outlined { opacity: 0.35; }
.diFgWt.danger { --t-btn-color: #fff; --t-btn-bg-color: var(--t-danger); --t-btn-bg-hover-color: var(--t-danger-300); --t-btn-bg-active-color: var(--t-danger-700); --t-btn-focus-shadow: var(--t-danger-100); }
.diFgWt.danger.outlined { --t-btn-color: var(--t-danger); --t-btn-active-color: #fff; --t-btn-border-color: var(--t-danger); --t-btn-border-active-color: var(--t-danger-700); --t-btn-bg-color: #fff; --t-btn-bg-hover-color: var(--t-danger-100); }
.diFgWt.danger:disabled { --t-btn-bg-color: var(--t-danger-100); --t-btn-bg-hover-color: var(--t-danger-100); --t-btn-bg-active-color: var(--t-danger-100); }
.diFgWt.danger:disabled.outlined { opacity: 0.35; }
.diFgWt.danger { --t-btn-color: #fff; --t-btn-bg-color: var(--t-danger); --t-btn-bg-hover-color: var(--t-danger-300); --t-btn-bg-active-color: var(--t-danger-700); --t-btn-focus-shadow: var(--t-danger-100); }
.diFgWt.danger.outlined { --t-btn-color: var(--t-danger); --t-btn-active-color: #fff; --t-btn-border-color: var(--t-danger); --t-btn-border-active-color: var(--t-danger-700); --t-btn-bg-color: #fff; --t-btn-bg-hover-color: var(--t-danger-100); }
.diFgWt.danger:disabled { --t-btn-bg-color: var(--t-danger-100); --t-btn-bg-hover-color: var(--t-danger-100); --t-btn-bg-active-color: var(--t-danger-100); }
.diFgWt.d-block { display: block; }
.fOXlIn { width: 16px; height: 16px; display: inline-block; overflow: hidden; background: none; }
@keyframes circle-loading-content { 
  0% { opacity: 1; backface-visibility: hidden; transform: translateZ(0px) scale(1, 1); }
  100% { opacity: 0; backface-visibility: hidden; transform: translateZ(0px) scale(1, 1); }
}
.fOXlIn .circle-loading-content div > div { position: absolute; width: 16px; height: 16px; border-radius: 50%; background: rgb(30, 13, 255); animation: 1s linear 0s infinite normal none running circle-loading-content; }
.fOXlIn .circle-loading-content div:nth-child(1) > div { left: 75px; top: 43px; animation-delay: -0.888889s; }
.fOXlIn .circle-loading-content > div:nth-child(1) { transform: rotate(0deg); transform-origin: 82px 50px; }
.fOXlIn .circle-loading-content div:nth-child(2) > div { left: 68px; top: 64px; animation-delay: -0.777778s; }
.fOXlIn .circle-loading-content > div:nth-child(2) { transform: rotate(40deg); transform-origin: 75px 71px; }
.fOXlIn .circle-loading-content div:nth-child(3) > div { left: 49px; top: 75px; animation-delay: -0.666667s; }
.fOXlIn .circle-loading-content > div:nth-child(3) { transform: rotate(80deg); transform-origin: 56px 82px; }
.fOXlIn .circle-loading-content div:nth-child(4) > div { left: 27px; top: 71px; animation-delay: -0.555556s; }
.fOXlIn .circle-loading-content > div:nth-child(4) { transform: rotate(120deg); transform-origin: 34px 78px; }
.fOXlIn .circle-loading-content div:nth-child(5) > div { left: 13px; top: 54px; animation-delay: -0.444444s; }
.fOXlIn .circle-loading-content > div:nth-child(5) { transform: rotate(160deg); transform-origin: 20px 61px; }
.fOXlIn .circle-loading-content div:nth-child(6) > div { left: 13px; top: 32px; animation-delay: -0.333333s; }
.fOXlIn .circle-loading-content > div:nth-child(6) { transform: rotate(200deg); transform-origin: 20px 39px; }
.fOXlIn .circle-loading-content div:nth-child(7) > div { left: 27px; top: 15px; animation-delay: -0.222222s; }
.fOXlIn .circle-loading-content > div:nth-child(7) { transform: rotate(240deg); transform-origin: 34px 22px; }
.fOXlIn .circle-loading-content div:nth-child(8) > div { left: 49px; top: 11px; animation-delay: -0.111111s; }
.fOXlIn .circle-loading-content > div:nth-child(8) { transform: rotate(280deg); transform-origin: 56px 18px; }
.fOXlIn .circle-loading-content div:nth-child(9) > div { left: 68px; top: 22px; animation-delay: 0s; }
.fOXlIn .circle-loading-content > div:nth-child(9) { transform: rotate(320deg); transform-origin: 75px 29px; }
.fOXlIn .circle-loading-content { width: 100%; height: 100%; position: relative; transform: translateZ(0px) scale(0.16); backface-visibility: hidden; transform-origin: 0px 0px; }
.fOXlIn .circle-loading-content div { box-sizing: content-box; }
</style>
<style>
wOF2     �0    �  ��                       �^��D�p?HVAR�i?MVAR^`?STAT�N'& �6/l
��@��� 0��>6$� �.�[l�q'�D�W���l�����IU5}	7hv��\@�M]J�g�T�m�n$�6�����M*chS��Q����ffY�L�K���,&�N���ǒsY��䛄�N�� %΢F��h�bN�f�!�60�Cn�)B�@�Lk��f�4S�X�St�hfIY�.�g��޴k����ΰ��UR%����ͻy��K�hhZ����;DZW��CŅ$q�F���(t����Ko.�M���E�)G���1��>KA�f��z=��"��F�.�5�b+��6���ۮW�M������ �Kƚ^�����7�S2;�����N\a}�i�G����������F�_�Q�n��ĘHI3l�������$U��������XZ�#ҭ���K!����" DP�5�EQDD�ٰ4D�&*B��+򖊨��"�+�~�T��+*�b}�N�"RrV?������F"��L7�ٴeB&D"��[���t����r���\T�4�$�#�+��lZ>3B�Lه��(j+xV����Ԩ��C�gW�C����-J%֊��=%!"F� D"$"Ċف.���_ڢ���O����k�o���@�x�XU�������w��]w�\4@P�\$x��J���:�����͚A�������B�P�-߼�	���S�L���|��%�EvU$Lu;�� ��Q�F�#0���0��m��֍�
�1�IrDJ�b�X׻/��o;�����!���XY3��;��ɹt:֝Rs
<��F!� �|��V=3�"���
	���b�$0H`���-��h�#��W�|��U74��A`F�n��퟾d���#���Cr�{��G���5@X.P�e��YN%���[�s��c�}�K��5�Y=�U�~9���ܿ���@��s�I�\�e����Y%��=��OS�)R�_Wv��7"? IdČ��5n�����k��~��2��"=��mٸ
�w�S$��v+Um+\�f�����-��i��	+;����?�ī�k^~��D4�������V,���;�[�h���
��٥�X�s�Q(�{Ɣ���=�4�濘B�]FF��a�1vLSL�}�Z��d�a��ZOh�˝���&�A��	)���@�R
��P�S�2�i���h�)Rڐ��M��jZ�<�&@9Q���mb�7�p�񴵧�[�罝B��)������ey����l�l�(�z�%a�ª)-9DA�kͫ�q c� �������+ڟV���H �kw�ݍR�&�uT*�
� OP�u\
c!  ����TOO����.�5�W%#y��Z�zS
�AG` ��i�_��{��	I��P����C̢���;�"�j)�Bͳ�$�T<޴�:{@���I���a����-�7$�E^�(�!V'w���b�XL�A�<�K$�2%��y!��1PB�|�ծ\�sUzzErߘ������$���堈�pߪ�G�֪kE80!?�q�@�.��~s�����!�@��|Sg��\�:�b+�O��*�����kj�R2���8�p�]�T�����}:�2�� �U�¿���鏅'��"�d�s���R���a��3#��h�:a���}�dMv��}����yn�$	D$�}u����'	���E�J�N���c��k�է��9�6�"�L����P�P�����ϋ���=�e��,�Rk	�+EB�:�5���#S^��TZs��n�QA�����w��"��P��P�G�cϡ���A:�042���0R��u�C��0��a
��ٓfF��Y`N�9]���0k��i�֮�tԁJw�(� ��Cljl���
anCPnE��p
p�2=�@���>ٻ� �?ѻ�>�G(�~_��ŧ�9��P �w����)����y�	�pW�+v�ߞ���8��S+nB��r����*�\~W������{W޻�޵�/�\묍?��ae}���R�c�˟x���LO�q�+�O.yr�S�����gmM����`S��ъ 3�Bq�t1�M�$�߫UKO��ކ��m~|F�;�����N�������pH���Ғ��;��9��j�?��Y1R�(�kΓO!"j��lc��O{�;�XT&9Ә�ΗG2rKY�:����� dA����9,l����HD#��rT����NO�5����t��ALl��oMgzSJ�}�X�Ҿ;����pca��을[�82��]i�R��d�T��ν�����;�� �M�H"�S;B�T��f���p��4I1l����`��y(bL����egb���VG(\ ���l `o`Q��������x����i����l�h@�
PP&�(;��.{�O`䤩���P����&86z�����q�'_��FhI�d��%J����B�����1	�$�Y��C�� Z|>�?�|،y��.T��ʈ��� �o&8����iP
x\�%<G��H�cg��7����^ݗ�?|�W|����:+��?���aS��}q���w�[.���O�
�����N��r��C�=aW�����3�{�5�ت���2߃A�ie+L߶�W^6�S[Ŏ�$F|���3#����Mf�!���FA��l�:�:�|��[k�������5�D#l����YKVN�tA��XAʍK+BU*��X�/�L�fz)0z�yl�������4B�YC9S��k8�H�i0�� /VY���%��iy�W��U��ꨪ�:���I�.��a���ls�5���}��~�a�(�I�7�Ȃ�>s��kԮ�#�4ȹQ�դ��J�zc5LF�s@ȷ jٴ#b��d�X���D�vI�FR�
�-B)� G����ڲ�׶��$�M��3|�nh\U���޼e��E7��'6�Nퟅ´IYb��2�Y�x
�}^W��-��)U��6��P^��'o^1�Ӵ����}�3d��m��]�5��l�|8OU��YqK�_6�~��'8*3�M�V
��� y����Ǟ-Z�ƸS���&p�F�P��&�if��j�.�	��m�Q��v�E
��h������ڙs�읃p���)�˚����/�c�e,z/�%���W�4����J�zs�9�X_n:��9���0��{����?=۟u��3Y��?/�go2��c
�8�$\�c���"�L�?כ��R����̓���Y�����?�r~8_������p��f��&,᫣~$5�p���^���
iJv�#x^�S5ױ"DB�#i��k��E�����~�8!HZ1on|�����m�am1g�01[	_��|�ox����`�������j90��p������[ c�b���i~�qֳsHC^�����d�*g�q{��Ŧ��l�I$Y[��V�Q��q���,��%�
����y����oB���?���VA�Dn��.2����?]�߆�e(�x@M���σQ�Q�+�(r;}ޞ��,�m��^
��q���������	t�������c����`V2�t	3�$�ֻ� �+���)�*�Hg>)7�{:�/��o�Xٺ�Ya�Oe.
�3�s�濽<"��g�U.� ���Oǆd�U�s������Dp�61�?b�� \h����2�jA�WNȖn���̪:9��M�7����U�Bt�J'�g9�<�iJ&�+�ѧ!�W����GN�b�r�gBA�5����!�[g(^��ɂ|��=��?��د�����!�J"����r@�%1�i��p�4�����C�ܱn���a.� �9���� �+�&��ʭ]�� 8?8Y���V.Ǔ�]mmJ�@!���x���<��\��8}H��c]~�?��a��$3-��E�cZL��bC�PO�V X|#a���lr�WDy��n}���e���iQ�[X��v���"~{Б��ΰ�w�,�;��wC�ǥ��P�L2��h!�r�ؒK�	&%m��q��b&En�Bī�l� ��Z�A�I_�˦oRw�g����
���aD�A�)F��&��.C�`_��Z;��O��(X��/���d�]�gH�z���[9p%�ل!���g]������F��/2\%�a�\.RT�n���ڱi�tn
�ڢ}R<��Y�,��A��$:vc䌎�3��/���J�� {oT����3�a&�<�g�<������H�;vF�"�~��w�"��x�3��Y�b�L�4g}���/�_N�
�����,��/k}�v�S�z�B���O[��� K3 fē�����o��
�*��z{��i{�(s�z�l#z�ߢ�]!0�tљ��Zz��W������?.Deq����!Cm�_�
�eͿ�u~���Pnp����!=�-��.���i��s�x�1�Ⱦc���P\�ƅ��p�CYa�B�i�8�c��Ñ^\J�'�/��/�uR���;��P��/V6ʌtH~ihZ�_~���U�)�b�ꆔǩ���=�(N0Mמ��]�u�+1^z쵦-{>���F�ρ�:M��2	�
Q�� �Y���=N�=�)��@�����$�E䞄�D�lH5X�ɿ�!��{P��ɕ���ׇ�e��[��;<��~�*������-�=��������c�Փ̦�����}�<�Z��I��e�4��¯�5�eF��������&W���!��ϼ��lx�3�LU�%`��C����5|��Ù���qgO��O��Y�!dHYE��'ؖT��[\�9�����8�sg��'���.S?�$���
G��%���5�N����~UZ~ү}�B�S�T8��J5YkQ�7J�����������
]��f��௼�h��#h�XqO�W�02��\��[�݅�����f�'�Q\l@;$q@/�GҌ(B?�Q�4�`Ӥ�mS�I�����qj~9�[Y!�֥�]U�ƴ)B@��q�)��(2g
��CL�1#AlF��D!!�$f����������Aw�<���� a`q�;�Du���*;�C䑁y�XG�` ��C&ؗd��C�f$����`�@���0� iB�f<҄�&��M��tl� �x03�3qf��)�(I�?5/���ಸ�,�������1�	�{���̴0Y:����d-��^�v�:�l�6%X�&��|�S�Uo�f�ޚ�꾙
�l�ڎM�ԇ��!}��O0곶�5n���� 
���t�.7
�Y�L�/{6�LPT�bVYόb�!�t�֫*��wUY���%��
*O�k(���5�g�Lq��W��Su�8B���a�
�YNh0��!,V����ʆ�tUM�%	}k.v1�p��92%g�v0�Ҁy���/�&X��{?)r:=s��j~�˫��R����Ց<) �B����5�ΐ�`��e��	��48�����h�7�(�u���w��K��7�!2��|bMV8�a�V�:6�S�a��>3M�����m���1/�&���V��d�g�=ny
��.�%p�ڨ,z�UVQf�,A�X�Z8ϕ�������ߒ��>�������l�%@�h`�>I�2~�����7E�&8�Ap hwR	������s�V(��"�?�Ǖ�?IU��]����z^"iuɒ�(T;���ΨeO���1Arx܎�}H�
M�e�ע��j'1yK�9���ؐ^9	�}N�Z�hY ���wBG�+
t��Eת��P7��9/�]` �H8���!árn��2�l�e�|שּ5K6��h���r�Uh���v��4�ZO��ȏ�@���;Lf
��5H3��X�mm�I���O�"]x׌���a�9������8���q�?
K`�]ؔ�O�C%�a����3N3g���׻����"����«�?�Hf�~�uk��wĝ��eP����=�Y�� ?�4�UXv}�)^r��9o��x]���"	����#�V�Ĵ4s�n���ޢ�>ϴ�y�"Ə��\�؏e%G��x�#��M�we�������嶶ܺ㪯�A���׼�N�s���K�ָ�35Ś)sV̲�eQ�s��	8�g����ZŽ�@�Z�z:d}c�V��7Xv�{�qq��ޘ�]�ʲ>YܵD�Jn�|ƖV���E?9��C ��5�Ea����������-<�o0����.r	\~F��;q:|���j�={�0)�_?]ohh,�z�I�S[9�:�MB������	rJv�ŷ��� ^B�Vd9�����Ce�6�"ac�(�
�MA+j
���l,�\	�'@J��:/W�Բ�k.ԍ�~6���Z/Fj,����.���G�O^��XKɺ���@^��c֓�����u0o�ʢ;."e�vK,����]Or��
����wK\��s}�#ڟ=���ox\�\0%�'���	�~���
��<���&ˎZ��?��u��0��������3oxI��_��N�<qj�m/;���nk����I'�O�ՕJ��p�b) �����|���	�3�l����Ӵ��#�{�i��ϋ;�J����>~�W�8�.�d�VhċOj�z���H^#��C8u�\��x�I��$��gS�ί@���Y!4��ڪ0sf~��9A�@
���#i��2>[�8ѼquJ�8?8J76���G�� �t������a�q=��e�ܱ�ګ��̅������UK��,��~�\ԣm��Su�d;֎@�/�Qq5G?��H�� ��Jp��}�s����B�S
0�E�q@j�40�=[P���()��Oc�egmڮ�1k��Vhu"�� �n�+ ��uA�������e�j|�ȜX�I.gw���t�)�J,xX�)%�K� K���.L8�`��䢬�i�(/��g��A��b��k��21Ѩ�;�3�|��,��)+��+D��i��2�;)[��Am��K6�aÙb)���E�Y����:{���m}�v|�z���I�����	m��|}	�����n�Y�e��<�c�F����j��X�<j0�K�-9�?�둽t?ޙb
���B���{�c^�n����q�0�W��ߑ ۏb�����X� 3�LrJ($  ��M1����'��&D-��gz��p24f��������p-�lM{�^���
9�������urCջ���U~pL�����p�"nq�?��߽p�8�Z�%�7l=�^`ʎ{%}�lrn	Yk^s�\YB����_۵ŽY�m�4��}���C�H����R�d0d
�� ������<���Q����3������n�{��>�D,Puw*��l<�^L�8���i�,�ߣO?�V��/��Q
J?J�������+`�o��x��d	��������L#c�;�>����˔�3ʐ��������A
b�]B#�:c�C2�R�ᐊ��v�Fל47�vPs�<5/-@�`�C;u�:9��|��)v��/z��i_F7��C%h\����ܪ�Ξ^%ib���)�{ְy��W�Mk�+��n���OE��h�r��
��	q�p�C��ƪ}�J��uP�{l���Z��}���#�č]���v�k�A���Z�����j�ۭW�,ߢэ��Ua����(���ϵI�GnfKe�l
+Z�h+�ک�^Խ�S��>��$�@3b�q@s��J��0ȍ��<!/^��A���E�E�F�n+����̴��2˙I��R�tr�I��˘�6�퀊F�(a�c�Re�	����$+����R%+������1U�O�/WQ�����]�{�!<@y��&M�cO��=�yᅱ^z���=���Ъ��v߈��c�_?4` 1h�/�HH�=2R0"*2�
Y�F�c�ƅ�F�I�&]:62�9[���ΐ$eDJFʈ[�N4���\
��̺	�&�J��09�hf�9���HQq�HŁ-�!���4�')#R2R2RF�d�\�fm��.���S[�&u��C>4�H�c٪{#�=��A^f����!`k�(�l�����Eq�z3�cs*�h�����g;6)��|���6N��	�q6
k!G�r�����q�~6"ұ% Ĕ�8�
�0~��:����
�M��������1��>�|��d�u'++��X #���pp�p��|'SL�Ga�cl���/b� �K.����}�ݗL���^���l5�*��7�5J�r��![���0Q���R��b���I"����*6�}��}䩩��z~�4J���
�m}�G>.�}?{�'ۚdnh��v���ׯ�z<��ݝx���ZHx��?y��^9���Řm�׶*��B2*.��()L4�����I�`�����IH����TjF&f6vn^k.B�Xq�%H�	���O@�M��
:���51n¤i3f��E��-Yv�eW�X��ky׆M�U�M�;�?���#��`�-h_POG�����I��?L$ty�#�0gY߽0 ��{S:�i��~�� ޽��ǯ�UO�i�ܻXP�_��[ș�!�}='@nVN�/��NN���Wg�v��a
�S�)�S�T8�Wg��s�t�W>��0�p��0���R�_���1��C��̓%�����3s���(�{)Ut�9�ڞ��{�<�v_�v|8`��o)C�Ai�B�4�.���}�>~�1s}�����<�>ق�z���*YV[c��/�(��$7�)����y��^��j��
�G�45�~	l��RE)�d�o9�_Ҍ��m7�MqKD@�2gO�o3Yc�cQV>����?>�����G�V�Һ�'�D6��x!�d"K�z��"r&�V�]K�I�����OG�;h�t.�Uc�O�ܵ~;��y�-�R���(��s��(Ѭ$�e�S��}a�t���	sa��.��$��0Y��x鋘�]��9��$m�<�cR6�Z������lZ��W�d����[Tֻ�Ȯ�ֵ�u�k]�Z�&f��ȟ4���s�/@� �B�/���d�SD�*::��3W��ls̕d��Xh�ŖXϑ�ˁP|��4�!��&��j;�E��K�+���bHE��Qit���ø����q�ĵȡp�Fg0Y�o���ǔ��i�r��h2[��@�i ��O��d��r2������b(\�J�3�,v��dr�R���
F��b��y��TWbr���h� GHDLB��>����['�r�/��A�်(.�vYխ��g(j�S*=�Gu:x��g"�u�z��'�VA�6R�o��� ��Ρm�ǜ���4%
i�Ҙ~��
�)��kݸ�����V�C�A���>�B�9�q��b;q#ޡ~��P~$�|�T��y~�9k��w���u7��S�<��K����7��ǜ��w}-�{>�sR�H�.�0�~�|�/���X>2�(�������=�`����ߝ�:�V[|���Y�;ǳ�Z̖�%UH["�O��)�W&�;){��
��t^������u�wv��;��X��y�)$��HƱ�B��E��Io�W��<ƾ��,F��Oy��f�gYԴ%pD$�d�/ӌ�2g���Mp����ƖGN�^�ɼ[�_�����?��TTI�۫�e��~��"��x.ŭ����"P�(�Ч�<�q�z�A��W�@ 8�R^���R�GY�x�$L�*"E��i�gH�.c�D��$M�9K�l�s�̕������_�`��y�-!
A1@��D�	1ɪH��9����|����yOUǲW�p�\{
��6���;5dD(*Lqda�E�>B��1bF�� Q��Vv��+�WYS{2Vu����H�]F�cA�I�K1��V��/~Z��S���c�D';���t�s��B��h՚��d��Rq*K�V%��%f\]�� yŤ���\ǚ�~U\�NH�je��0�a�f�6�N�͔o�P�k��U�Uݵj
S]I�c�ٓ@���P\����Z�$�`��ٍ�E��Ў�R�"�<�i;gp�P��f�
�O#���Ԝ�X��&��!��$'�V+;�z�=�z#�	����=�H��|�+��*��ݏB�j$���E0\��oF������"1Iq`�:f؄Ą���=,Eb=`�?D%F�kc7!L��1#IA���P�bG�AA��d{-��v-'r�/��@A��k[��O���eZ<�,���e*L�����	h�t�CO�F3�|o$��=mf/#�.d>��<ģ�)M`^yi���ċ��j6]�����)�1��ј�sk���SW��T�NN>���{0;�J�H_����fH	���m�|�Q=E���u�:k4-J�l�%G�ŖHD7B��{ꁱj��� �O�֨��j(�B�i".�߶*�6P:�J�p�Da��CB���
������@l�ģ8���9W�Z����z���;��u���������I
��bF�Y�{.xjܟc0#��(��C�>pf��K��ݑ�C�x� �l�� �6��"V*���xS��1M:J�d��2�"QL�CBcB&?8�
��ul� :�����2����fh:"�li)�4�<R�$Ɛ])]!��S��l�,��$ ז���煪��Z+�X3�XYJA5�t�Ռ�Ћ&���v�0s��ȗ�Y��HXS}oO������B��$,��}D���/�쵭�A�q
�&	�KU��%�|B�nR����vD�y6�~�s���U8j�m6Ȓb�D��l,on#AOoP�	��*Ä��M�Lf�� Ȉ�C�8�lU:nNF6#����
CEY�X��If^��JՐa�|e
��<�ز`L�%ْ����n�`*�����:�Kڻ�����ϭ(��h7��J����%��
V`�K���c�+Sm�8<B���U���)�$jc��J�+]��52fJ�I	���̒�G׍⑚#_��Ck��⧿�K?�������)����|�W~�G� ���Gv�{/�3���9����Һ��h�6��Eʧg��
,���-k6����ve+^�Z�XѢBW\�R�c��@���h��Fq�T� ��lb�!xx�:���v�/��Y���
���Zl��Fn�5��-��>�ꆘ�)Wq�d�VRa��B�JS�W�|e�BX���<ô�?4�C��M3�rՔS�dR�&��(#�4����m�H��:�@��++�5M5P[��U\o-%**J�7B��	Ğ�D_����IUb��Us��Hh��Z�"MHM�����4�lT��F��Ŭ�7�G�ZR��ѢF�ل#_�:���z�	��S�ơ֌�/���PEQAA�X,��`0$�����6g#��fff$I ���*""������Y�J�H� @UUUDDnD�$I�$I�$I�$I�              ~�$I�$I�$I�$I�        ?1�&sʄ�I�<I�QC�ȑ.Y�h��<�@��g�W�J1V�{�c[m��r36/��z�)�lUUJX�� �=�O!!A	V��$I  �N�)�,�xc	QP��^�W��U�z��V,b�1=�Tɸ�K��<a�!����*ql���X�5.���E~߮V���&�iQ��
=�T*!����Ç�e"ut��d��Æ�L+�5)"��y��ɷƔmj�)֫EB�(!؋ 
N ;�D�bE��	��L�`���
8P�a���ڧ���|���?(���ɑ�HdI� ab� $zd�!E Zd��b�@�z�׫+ˊwo۔9_�?v|�Eb���鲨F�{�g5���}�F#��fff$I  �$�����a
�L�H�҆8����K3�ÜE[�X�`�?��G� �p'̿��|S�k����n��:@�1w�v��5�lz�]��H���je�;���A��*+�	\ā,b+]���}b+\Tc�B5Cl��r�H�l�,sU���6
����G��p���O�Js��J_^�����h�ⵖ(U���jf�f�h=��Dq�+����g�s6o��z`iF�J��CD�W�jT9�P�sD	5�+��`�Q���(\@���¤]�Ve2�`H ��D�@cN!��Nd���"�@��)N�],Q;�Z��>.�������n�VT`�*�0���~2k��9"s�ɛ���Q�4'T �ؐ4�</֕a寧蒴�����B^�M����۔�Ģ>�̅u���"��GINt����%>�����f�^��^����~�b��Z���t׏GVSNi���al���Z]6��ϵ�G�D��,(����롘�ڼ�m�!}���	f��7
��8�9�����|&���@��~���k�d�4���͞6�F@���[�{�B�TL�ؙ�L݌��9�C<�Gu�fxo����g��t
ո������u6>n���l�L0 ��K�����kOgr�����fb�N���f��72� �*Ŏ�3��Q
��|�kz"��2�o��}}�8��>e�5��3��a��77���ٶ2����GZ�[���:1�]5D��L��UPV�A��D�
�U���4��%�J�P|۾4C�xQ&
4�H���҈,Ѽ�$�2�Yg�R�-��
XXvDZ��g��D6��G3�F�QŤTM��\�'���5|3�)R�`��+3�0Iw������D�@'��I�/���&�gc�z�4G�¨��ތ8�S_���=+��<6���!���z.��0\mh��(���Wsu�&\�Z��S�(f��f��S��:Y�qcW� ]�~����BA��T���_z!���1aǑ35�~�/H��b%�i�i2��U`�"��qD��U9�/]s�<�X��j׻KEgW��l��
?#Q��T`��������dj���D'z�>�Ό�rn��~�q;����h��ڱ�B�����	6�xt�$�����4��1�Q��*�r��F��V�h9���,R�CSF7e7k&;�;Po���{ѱ���Oɛ��=����dy�=8~��t�������Fb��b[�Ί�����T`;*3^=M>9m���gHU��M։{�9K�#�B�"7 )��*J�=��z|��;�vDS�ɜ-�0��I�,M6��	��<�g��d|w)uv$��P�7���
)�bz���|��\���B�s��Cj���H.L�=�s�wl�� �(������ב9�>�l�ϖ�/��
g�u����5�e��革�7֌4�������>!�{�7
�Y�f��}�s�k��P���,����������Z�ׅto�y�?w����=��#�g�������M7�=����r��v~ͦ�����?��'�?U�S�~f����N��7�c����i�$�m�].�
q@�NcγZ�O�w��JO���|�0/��N�ΚU��9'_�/�.��{Gq1i��T��yi���+�+>+�5�U�ե�3�#֧ޠ݌�]zWq���^�C���b#z��mi�c�F����5��躣I�$m�J�$����忞u�չ�=��w?�������|��'�G�P=D��K8�d�MÙ$���u�ʹ�b���]���� 7\�KB��拃Y��[uڰ8������1￵�)0`�n}xT���)(�NL
�=\\��6;��-.���}�k`��E
����� �&�_Zy�[����L�n�(�m�x��X�[�l+�-�X��$~ AvZU?w\�;,��_*<��5Ą
G�4n�m��j�a+I�
JF���vA������^�/��+���U>[sݚn'��.G��O��wϭ����'7e���-���
�hJH�]$�C�iBF(	
a ���/x]m�~G��F����̓�������� U)�S������B���r�4�����r�鯾F8;q;�_L�2���H��Nz_���O-P���gj�;=OfW���#����n��k�e�6إ*Z􅊮��nQAK����`
}O�9���gym��X���D���
�O�1a������Lp�%�ƋTe��xM'�.E�U������+}^D���J[}�w�tm�~�����cȔsC�ƍK��,D�@�	2�ls̕�_���� �Fy
�l����
��b�%�Ԩu���r�K����W;t��NxNw>�t5��n�Ws��F !�1�!	�n�f�K�,խ�`���F�9����3�K9;�C��Ե�SY@���m���8@�˽`��%�6 ,
�~K��Ljf�&z�r�)	Y�C�2������ �<<z��6{�-֩�@�p���U��ٴJ�ߕd�5���@Ij?������2�Av30"P�	��ª�F�#=�l�M�	$��ćO�Q�t��M��v0���.��N�1��̤�-�@!���=�Ts��w8`M�� D��~q�1
��(��[K/��i밙�vW�M"o�fvț����f�\���	�e7a55��'6o1�YC���Io��;۾+}�#,�9�b嗞�兏��t֚�����
[ڶ�뙈���*�s��)v|�c�3����Yi�=6!c̕@r{����������Ң��u��ck�mi��<�̳"�����d1\MxIE�-%`d 4*`r�~��\��l��,�(꣆��
,�ze�'
�vQh�S��A�נ��#Mz�Ƨ��'�6����o���NCCS��6�D��Ɇ��,���/L�
��9��X~�6)�]�<�j���T)͎�Ŕ䥲�FZ�0��x��
��#l[���Taۺ���f<wo����q`ՠl���ʻ�~!E��:�l���ճ�T0�?�#LosYY��L��T�Qۃ\�y
S�����%�׳��b��%��@�{x~�-��[�1b\�a	r�ѵ�}����{�eș�'kZ˴��� �"v�K�
�^�b��s*t��Z�/�L/{����h��.:�_p3MҠf���<<��P��P�R�� m���=���u�83�@�
!=��5�[��m����j0��*���d�R�I��Z��J*zl�wͺ�N��7I۸�S�Q�2_j�X8@>���ש'�;Pk����#�'`pF?,����:�S �n8>�pu�<��b�},��>YF"�t��V7խmd�q��B5_y�ѓ��5��ْr�7i��v+h�}bwB�2�Z[{�`�����
�l���`���cT�L�(�P��
�y&h��n�KEC̷� ��Kմ�)�6�TQ��5S��5���ufj���H���G1�a�S�<S��(�_��x�Lk�(�������"��gFݩ�O��!U��븽+�T�o�my��uW���Oo�]AO�(���P��fe"B=QV�F�X�㹯Ň��W�~����g���A�֕�T�_,��.A�bj�Z����zW�������r�B(��*Z'��x�˪\�
�{�$g��9�I�8���?�r�=�4 �s�a�G*���OP(�L'�0;�j�y�^�|�ߧ�R�J�����?�ۊb� PK��Z�ty[yT=��s�
�x�iK�G���̻�X��ĕ:�9�;��G?���HJ����
�62쾕M~Hk%�n�+D�nr�>��8�ӎ�9���
�wD��Q��NA�a��	I"�o袼lp���o��(�n�p��ףo��b@"�|��~��1C-�US�1�ſ��Cb��1��B�9�\��#�D�L�;B/tL��1�]�����x7G�7�,���
#[VaFZ�b��	�\cux�ڜ�$���ǥ(���#��t�ʱoWq��FA-KOX��O�6xz�6fyf���{�k !n��ut�@r�����z���(Q7���<�tm�[�;����T�ƚ�[oS��;_z-�<�%(����n�<U����Ԥ�x�1��'Ԥ�\�U�W9q��������~�5�si���~�w�D3�s�h�4��?�)^�p��I����riNy�IN̢�
ɣ�f�3��ݪ�,S/ y���4ٍ�g9�a�C�5�IP��_��D&+��\Ɓ��
�����ϙ�N*όб>����=��}��ZR�3��k�x�d(M
�`�����,�V� ݸ�
��p/��Ј�����
�60%�:�U�b^)�`&��!|�	g�.{U�M��
Ms�I����G������[��־�}��b�+���=�&���������e\��P�_:8Z�=G�U���~�ÄK�Ҝ��l|�sT������vge]s�5|��\��!�N�1À \���>_x�U���~��zl܋�;~�%w&dڡ��[��yݱ���
a��qL"�7q��}q�\w�f�i�mvsk�X����G(:���;ch˝p�������m��	ʎ7��Mx��cƙ����(*²΍UtڡM���W998Y+Pɗ;��-e~:�咣�m~T<�W��yJ6���ǥ������s1���p�.<���ҹ���/H�d���d��[�u�v������i%f B��=�PJ���E��`4R�dj4�䬨3�u����&ܩ'� #�8/��Ye��� �3�� ��=@�g�=5��>fH���V���Fg�.�Z�g>D��o�k}�>�a�iL����[5^���?R����Խ��m�v���!����U�n�H5�w��!�
�Q�9r�۞��� �4��f�{{�z�_��^:sW�9W(��$�nG�u_t��X6�*w&sX<uԜA�T6Q$�}D�)�RB˨3w�A؏�Հ�c��~7�������5��KV��T��a�%�=��ܺ�b��l��d�SЩj'���|��x
���.|�Tj�8��7NjFj^�f�S��j��0�)� �,P��πF~~v��/�F>_�q��x��Z�f�ܲ.
'�|�K����s&��s��>E�˪	`�<��ܺ�k�}��Ѱ*���5]�X:��8�nn�c�J�ߐ�C�lf��o�y�\a6XZU%t$
~+~O�Q��"p��<m����5��q�\~?�Y����~}�_V���圴�D/�{����L�W�Z�u���Kzu����e�ҬLVf�].ؐ֠Z��M��)�{�p6 ���vW��V�-�[t��l�'{���>����̖����4�u}2��O�W�Ql�dc�c�p`%���U�������ŕi��:�֕5#�`�{V/��l�xݾ<F�#`/�9���Ek5;eR/~i�N@����>	}h(xb6<��8�7,Ѵ1�����QL+p｛�/N�N�y�Eו�҄�{4�fq��͚V,����ۈ��:������ܷ9������8�0���V� 2��������ց���_��(�zκxپ`Qc��'2
�t��&>��]#�����l�4`D6�	l[� jK���lml��䳕����t�n*=m(��ʳ�m?�4�
���� ��o�$j�1�}��:p�M�q���{�^���X�Yw�H���|���[�3ѻ���B����k7�q�躛y��.��������f�
<��m}T��,�ח�Bq������'5Q�{�L�����L|e�=#|���#�MY٪�LoL�k�n&��_�OI;B�|x��9T���u(Z�풕h�}����vxyх�p�M>���TH(e�I/ڎ,�J��_n�GJr"�Le8��o �(�MF��e$���h���a���z�i=���E�$�;��VŐ��q�_��M>�גg������D��d��ݑI�I��y�'�RL>�N%N�q+��!�uk���t�K]փ���Z��ONS.1���$�Z���@��鸈���]�.�j���{�ő�V%6��r'
q��T����I1
�[ʭf�ʬ�<ԗ�\�_)U㖛�9��E��p�YN��Б� �kX���?m3ZOLm���nV����+�G�['�a�����Ը+�
��6U1"͝�\�KNV��;�f��IK���l�Փ�B#���� ��̤�^TEd��,r��ђ�#o.�-�K�+-�@����6Ö��
ۏ��N�6Ws���dw[s�رz�TږI1�8qJ C#��d���x� �ŧ��rX��f��:P,$�~��=(��e��K��Ĳ���4#�VϬ�06}�;˯B�=1T�������b)���R�w�OW��.��5��,"��`���[
���*�tK&`���ӻaZ�gĩ�&�rL$^n��������iđ���7�`G��8V��:�>C^t���x����f�K!ز4@e/�{
{�!d�"��}7
��)���8����^��3'Oۉf�rģ�?/|���I�$�^.�oe:�$W&\��l�$`����l����6�F��>�>e�
wYQ�[�P+-�Ug��b.����+ �Ͱ�����'�Ǘ������K��˽�ͩ	{n�,�%��E��>L���^���9���9}�oj-/��)ˤ��,v9֩��]f�������~�|yFAvm*>QH��7��u��S�����U*�%U��"�x��0%�qlw�]?��_ZϫT75�+OvԘ�R��D��Sߪ)>Z+gH������<%K�M��t-�w�8��$���C=2�.�gQ<��yfŨ�yZp�kt��&[�;���W������X!
(Jh�0凃��f:3����
|t`A|�N�vOG[y�u��zc�>8Y
��q0+�e��{w¿x�����ao��g{�J�ϭ�b���|��{�����.�~�<��s{��;@]��س7��Gq��q ��<�_`^(}o�/���L�C⚣X��:��O�О@9��XȖ�1'������u�E[/�����9 C�o$tg�0�
�쾳t 7ր-˷]8g}s꒫���k�T}UCU�����&�5#eU RZ�r$�Px��������3=e?ޭ�s�1<�n��Ԛ��8�#���o�ܲ�`�t�_�͵deb�bSyq^�;���4�$�`ۦr�mS�jϝ�K�k��`B=
Rwl�
ц:X��8��_�ؐӁł+� �@h�)_�< k�B�T���eܺ��у�֒���]���k+��+�1�-L��-��nt�!�����!�����f}m]�wOg`'���:����q};J�$�����F���^�+�zu�U�c"������^<���wX�ޥy�*0}5_�}����jqp���
��?��j~h����awe�a��Rh�V�Ε+�0=Iz����Gv9v�|N��we�u8:IY���=�B���{
���B}����q�ƂK����~�U;kS�f��ʚ�<q;�SJc1u'qE�A-�6������e�,j-�+�"�c���}�Uc�]��(7�N+��Ŏu�b]��g
Pr�oV}O�PYٯ6��b�"�2�q�y$���Q^�E�r����f�X��jO�Zgg��?�5\1����0�l�d��/�U}�A�R�����M���9�u�N���FV��n����bR��7�����,4�Ъ6+
�[*>���k(�M��LKeo�`�0�(L��:�D඿�����Y��t��\^uI+�����/=h\Ҕ��=��kp^4s%�����ۙ�5��>�������ڐt5��1tEbc�c�0h�d�
C��WR(�B]<�mtL!�#c�� ��x#�r~���LK��d�,�w�^_$h�W=1�o�T~�q]�U*x���l��C�޲q��p[��k����"QJ���)Je��Al|���6x_z�Z�E5P�F3}�UQ��r�^�*5����}.�Bg~Y�t]z��s�߱����.��1�"��ǃs6�xP���XΧe��&��N랆8d��f/�_ ��Z+��
1�4uUW���S��F���|��T���!��X�N�6]ҥ�Os���X�g$q��s>����*��Ҭ�^��D�ĩ,/8�	GDH��ј�O�/`����xB�%�:�S�K��*A�)�׳1d5��ST&��DS=e�|�8�Jr�x"�%
�{\;6߾�
�N��z����`-wI�mu3�lD/tZ�hr���v6g%c�P�B��.����rl�+6���"M�Jv�l�6o\�[)�;G�����]�
�Y<�?R���x�96�f�M�Ҽ�͑�4�w� �i��T�^���*2Y7M=S̉#5Ü!��i��� }��BaX�C��U��C;3�rw�d����ګ���}@0����`�+ 6�{W[W�Y��'z�_p�����˒_?Ѳ�����^���y���{���5�aZO�e{�Y�4�դ|�R'�\֕I�p�vܞc�h!�D�r���������g'r/���p1�����ef�{���e�r��,1CC��є��i�|�������+����]N��ȏv������}�
]�r�u�J��ڜ�����R?1��\��3���x`T���O�J��\�5Cɦф�k��u�z�d4����Zq끶b�y]�_��w_������������ �]=��ᖥ���9��������v�_���w�?�0�:�V�)Q+�[���u��v�v� �:��&�NÛ����?�AJן��&�Ķm��w�N?��Ӎ>��ZŔ��}5�O]��|6ϯC���G�]3S�&���pM�}���V�zK��:.t?���Հ��ܦ�ћ�c�7zA��ى�	�+��A�J1/6�J�R�<	n�836:����Ѣ�4jt4�
�
���� �LQ��`� ;23gE��3�������-�uh2Y����~�&���[t�f4�Z���şBc), ѳqN�{�S�f�̄Q`�O�Է����FpQb�s�P��1��S���;��:�1Z�2�A��eek~�5�ދmyĨW���ў.�~���b[��4?����W�7Rz{S6��EV�$˵ybaA��FsK�#��봷�2������������i>prl���\���+٧�
�g�����,wJP�� �q$զs�exB�H�k"W-v$��K�O	r��Ս���޽��M���^�Q.���Y=�OSR�VT�L2�W1~�����o�g��
�e|�?�5ݵ�5õ�ˌ/�����������s�7|r�s�ޮ<���pN$,�ԹA�E��7���5�2��t��lg;c{�����`��d���������Qe��D�2%xH��db���&_��N��>jG"1V��W^*�]5�Ȯ]ʯ�\�ϹVc22�M�ʑ�a�FdM>��.�&���d|�z����OP��.�{�N�����'���U�X���S�/4��@�/Hf��}�U>��Sn���.������E��#e6�������iJ&#:�D���6�D
+�O�.�Rp�>hF�h�w~h`�\@g���$U&���HQ�db��� 
*�E(c�b2��6Bs�G�3'�����X��w����Ϝ�	l��;����'|*h������a�6���c��_�<-G$J.4�w-��z9��(�TV\�bۢ�噽1��-���y$zfBh�<AD��Ҳ�Ây,>~h��uǉ3��9(�4�m�u��2����ǃB�v�T����6���������ݾ��:*�����A��=��@n򬠠s�w���ׯ�'(1�J����}��G�ҝ�I�x2�e��yj;|=x�ͩ	�'�r��a�D���q
�hl",�6<��8�J5ERy%Iq��xb�;����5^f�M��5����7���wm��K<�
�cPy\̮e�g��f=���m��������T�� Z�!��Y̤3�N�Zg�����K퐽���#)�z�Ni4��������$./)��CB�>S���`H>����,�I��)�*C��r�1w�����h�A�HL�dvt�b8h��)6E�%'�,lB���py0llD
�@"""б }MG˵C�=AF�"�сE;lN\"��+�s��M$�U��-��>S�-�z,�w,����r%X$;91��T�_���W��k!�`�����:V�j%z+9}4��r�sȒ0��XJ���#��G4 Kɇ�uGQ�e�[��_�e�����@�_ԯ��4�&�����j6��MgcybI�0�G7V}ߨ�&�b��<:���csQ��>�&6rC�.����6�h��9F���v�?�o
h&���a���!���^��E�����N�+���J�l៚�T�yW�r��l�v�!+�v�c�j��������R��o�Dٮ�5Z�׾���)�}�_��Yy�{z�8t~��	�0�8�� 	&0gJE�,��T�Z�v� �!��T�а
��5Ex���bO#Aɰ*%Kv<W�.䩜(�_�U�t��{e�֑f�b~]x�x(��O}��{z��޶�j&8�*ߒ(�-�Ʉ��\JY��&��z�ǧ��͘$}�
��>p��Xv�.�L�����&����-Y�jb9X�m)2�Vg���}�.C.����$�M�<���%��.��1e��u��l�F:�vo8.�a/�4O'uo$�3"H�H���>�]j5���gƿ�ۑ�2�.��2^��h���$
B1���Q]#�$H��!���
�\,K"�0b;e|���DO@ ��l���%gX�PY��~��5��A����g�e�W�G7^�t�婢�n ���|�5gW雺L���y���M�1�g�#^��kФE�<._J��	�hD�k�6ZP�}&޲���%t`+��XM
���ej�k� x8���W'���~h�y��7w�Q4M׷o}6:������Ø�h�@ � ;`^I5.��ע�k�w��j�P��{�;,��W<���wz�:� ��/Y�A��C(|7�j�2��&o"�ǌI�eŝ��`Ku�]"4l�<V�5��'��P#;�eM���]B����tSWͽ�����q
��N~5��'�����%t�Z�|�ԉ��_�X�J��/���9�����2l-.M��ǹT��k�( e��9��H�Wp�;\`e�n�Ш�\~�݄�s�'�G��߇�ͭi��b�����%���l`��	��Y�
�b��߹y���{�}< ���in@gv�����ȑ[9�2�%Srp
��5eǨ�RC2�5x��b���Z��2pL���@T���������� d;a����" �ZPp7jm]�.�v�Q0�ý��֐��=>EѸggȤb�vya�߃@�=�ў��b�vBUb��Tp5��)a2�t�uX���+T�j�����D��1�^�?��y@��;��j�g�ݺu����`P�2�g7,߀�U SU+���'KГ,O�y���@����.y�_�[Ӽ�KQ-���~���q`�Ϛ�Eh�?U�2�p1+P��\�c9.�q���_v,�a[���"�sߠ���G�����a}�1��1������w1�)7�,氝P��Gӌ�jN待y��(|0����KˌI�����h���/��$�ں��Z S&,V;����;«^�c4�&�v>#c6)�*�T�R�Q*�Ŗ����󟌫����d�Pfp���?&nE��-�w;��A2
�<
�6Ϋ�-�*��X�1՞t�Y0�И~oҌ����1V��j���k�jԎ4(�B:�`��?
����4+]mkl���� Ļ���*B���Z�a �;����w~[�9����( Ƭ0S��쉜��B�ʱ�x�q5^ �) ���6Iz
%ZT��<���0
�j�D$��
�-�\�4|�O@b3 �U����5���Ac���<���c	��xK�8��L�q�:�#�)m9H5&�-�²��=����I�Z:ի�uҳ�|`���}<��&�=�T�gd<�����y
 }~��֜��i����X��ʏ�_g�T�ù��c��Ύ�G���:���{��p�j�/� �z�~�:  �0S�}1y�g��E��37b|*�e.JQ��wjv����Zȴ��ז�5����d�t+d���~��x��6�$CbXcm��t��<���O��=���
�y�AԜ�-X��Q	B���/���N.�:�憎�v�=�o{�`�y$���������,��$V�����ap��3��C>D��R�O�����M|�E�z��a|��qJ֘�����ܢ/�<��P�5���:A���t�����Ό�e�U����������f$G�tv?ث�V[Y���-�W��ԛ�Qf�2�وr2/V|���f���|Ǎ^J�7��J�v!K�0�2�}ep�f�n��0��ɀuGK���� ��t�}&�`)��Y�?K�F���,| F�b>�_�'��JG�܇g�vK��gJK�t �ȿ6�W�=Q3t� On
D��K*�.2~�P2klRlU�!-��q��Xjv6 �h�>ܪ�|�50&�3���ʓZ��Nv�<yh�=S�!�>k=���g��j(�P+�Y���?*
$�ɱ��%�n'����o�mo ���
���`��L_��6�`�\�q��F�}�r��:k7d�/^6��j����Lh���T�盪���U�N� �fXzu�Z���y���`?��?AT<��"{�R�m0�?�c�A���Rh^�Y<!(?،}�Γ��Ku���3�L.�v��Bp�[(��9�V ���t<�#�y���v�k�W�C%��Պ�#��CN`{�٠S!��� K
��`��u1���n�A:�6���*�_�N[饔B|z9}E���?B;�s�=ɕ�M�C���������|x0���@��V�c�w
�
�����|x 
�UF�~�rhgh�;���󤔷ou�k���rS1���y�1B�Ke}�s=;�B����fh�Vg�釲�xE�Ak�iA��!��y]��v���p���B߀���^Mi
!>�M_ѹ���2?�^(K��q�v����5x�U��}O	R(��.��\����u�TH���5d���ԃ��x�k;�f|?��o��U���}|���奚֋� �G�����!��ߵ���^���K	(�oD��{;�v~8&�������v�����Q���=����4�b���լ����;�\
��@?f���<�7���-��~�� ��^cI��˹�Ь��e	;����fh0	�
�����	4��hR�z�L� ����]��m�@'{��:�u��R�/�q�g~�O��M�~e��b������~eHc��0�r�]i�YRH�&���5�lw�%�;�%���f���>��{�bNwgp Ƹ��kG
�70<�CƑۏ~s��u9;r��ٕsb�~�m�{pt��W�{��g�N
������{7��p�p�p��̰�X���+���H��'�>����O֜l+��pͩ]�D���g��3���;ܒ33��,:έ�r�s�;�����:��{���/m�Ӹ�qC��ۋ�)���(�"������F>A^SUӖ��J�*���ࢰ�yZ����Kw����DQa�Ԗʖ�Z^hy�lG��e��jD������_��9�ll{i��ˑjy�����_~p�Y�K�#��1�cEGUǖ��8��<$/�޹����C+��2܌��]K���J��mՁUg�f�v멞_�UﯽE���:�b��
��N�)�ā/6�h/i۵����=E:�Υ��g.�0���Ʀm�[��
)�� fH+����,C���?�����`����C�d���@k�G������K�^��w��C������/�/��ΒD����@e`e�%p>�3(,$
R�Z�N-ݶm�޷}e�
vF3�%����������߷�`�?نx����CD!!������;�C�B�M���o��8�pن�	;F
����v
W��q���G,En��̎4�0)l&�-�/*;�u#;·�E;FD!>�(Q�D��
|�=h���C���Ĕ���t���L�<~�=d{8�q��з�?�6q�������q�8q\a�H܅����=8���xK�t�����S	���9�x;p�b��##ۈ�w����um?=?�D_b"��%���t�)���O�;�78R�\7u����Ǽ�yR��O�V9&�����{�|���n룁�(x B �U�d�/��GZ~�1�?6���|n��vi�x
	�Q�CE4M?بﲮH��^[�`��BCƇ�Z&G� �)�9��z�k�)�_�V�e5|��
t`T�I��Zr�qkw�'�]�q��)Fp{�����+�����a�Qr��4D���~�tR�:|
��=�&9h1
�ȵIOy���1�Է!��}�i{|k�ɺ�����p�U@�4��c;Ә$r	���-�̨G#���
��t�h���1����������)��v�z�;��jk�� �l�d��=_��$�礜��;
��������9R���#'ui��V�,~1qe�B5"3 ,/�������)����������5NI��=|j���k>�ƣ�3�*��cu�^�И��*F��bj�H��6ty_Q��q��4夹h� ����
Xmh�uY�f�D䢁\vyG�u����s�%6��K�Qp5(������N8��g���|�R9�q�fj����ER�O�I�L	ER%t5Y�RM�8(�<G!o�������k�sdb¿�(�[7H�Z�[�k�I�]�l��]��
PK$�?\��	J7X���iW1!�L6B:�ʡ}�m�YPX0��	��j��ƧOʃh�(1F����z�&	�ڜX��%)��R�>��s��=L4[Z^�vW�9x�j�T�F�� �;��&�/K�����|����u[4�V��= �!��mf���R�c���g����(T�	�x��L7u
����,���5�23�K^���G0'y�J�+�oV�{��E%�f��7,
����,�β��_jx���쌮qy���Dw��e�X�����p���Ś�ߍ�`������~�䰬����醹�	��Q�� ���	>73*�qKl�f
>�ɚ�w�����I����f?nHh,�n�6J)ִ�< �*kܱ/�F�S���V���!���u:]��w~�dl?TX=N�nб H|����L��%�B�%q�B���"���?	�>�����k�e�$�`�`�U9�3D�O�g�S��zy��s
8�#JU���d� !vt�
�͜�N��A�M�x�-و��cL�wH�ÒJ\ ��k�޻�n�m`�O/G�~�����av
e���(J�`��C��I���V�=Z0�E@�M�pw��|>�GL����+�6	���P`�}z;�$��s�.
��j�W��x_�7���h����{m�RpZ�����
��3t��kw8��VEE�Ih?��]�2&5 ��a�Ѣ�,�ש?1�6E~\X���~;��H�;���t�����B8�!�=�X x%� 45�R��77A�U%�v��i�(#��#��k�َJDW�}� �{�[�@�:^,�z�?�����R�ͽɇcW�8w��]��v��٘h�E�Al���x兼z��&��H����h}`�D�����b��(h����G�E��@�IrA��6@p�{����a����έ����MG�[&�祁�ζ�-��a|��:�P�@!)� �g_Y��!��Kȕ��@��� /o�\ϫ�N/�'��� #O���T�կ(z�=tw��
�ZA�Vc�=����R�3�#T�7��#�4��R<�m?�]}S�3I��X2Tl�$��v
w.��>F����S))4�,��+&���������������u:_��׌���0��$�hI�1� �1!��)������"zi�/j7Gt�w�K��#�1���G8��ܬ$�D��j�s
���1d!��V60+�L$6x���+��m�ep"�[[�� g�sE�P6���6C0�� ���"�D�7dQ�|<��K������c���ծ����'�@�02za7������lK@@�K���;Pff�~I}< y	[K����[��pH�T'5�-&���=�kD�|�;nU�3�fl	OM66�'���ڥ/ ?�;Ee��"�J���u��w��̜��n�J~wg\.���a��"�
�$�P3�A]Y2��z	���@�a7�)#ui:=3�N-��@�U�[{[���N%%��ɉ����=�	�����(^6N�v����'N���C�b}̼�Δ�UO^8����߬%���Տ���RL�h�k@O�a��_�;w���S�QI�P#�����k9�fu`^�D��&��Bw�
:�fp*j)�Fpq�	�C�׶�ҧ6Q�̟3�/[��=��2�o���~~@�>O�9i���%��hd&VV�8����T<O�0�1�v���Ϡ��R����Ҵ[�d�&RY���]� ��]�"�����-y�i�]I�0��<>�C���uK�\�m�X�.�:��fp���'�����eC�Ê��ڜ<Ԩ��Ri��-X���θńl���-�Ц!!g�Vd;��]$2��'������m�H\���ʔ����*�Z�y�tvҹ:�vt�z��k/Xf��D��0O��9��؟|��h���R��56�m��-b�I�a�/��������Z�.���k>Gh0Zrݎq7�Ӗ}�nZ��ܱX)3��vg 8�6/_�w�x�I@o5�b5fF[�n<���5@�I@���O���� G��£�A���
��	�8S߻]a��F� N�z�}�?�,�=}�Y;�vd-@�s�^^�u�O�)��yK�J0�0h21�I�5�A=q����6��+P"�="p��	[+`����N�_�|wJ��{%;q�����&�]��q��i֨{��7��<X�����A2 M��0��5��]
�^��+�q��k�rZ]�UڅN�&�����H�#+3�w�/s8$qx�;�)�p5��ٳ�gS��"���a���y`��[4���X�A��ʕ��Kɦx�ռ�Zj��J-O�D�ŖH� Rc\�a���,�
�+Կ�;��.|���������a3�P��q��1�
t����X����P8v��3�k��-�@mJ�J�
�>c���p9��!:�B�l�K��Ou�XCR�,\w;�8�AU�oP ��>��a\�N'�1��61�)EC$��>� �gJ��S=�~]�Gs&�kvZ��
��b�?�^4�k�1\@�@ׇ'a#��ݶX̮��zV9��f��2��B�u�����1�)h���p`�P5c�ٞ�<�����8::��I�iР�G�&�9;k���ަ̥�'$m�B��`�Jʴ����@a���@lm�>����9�[\@)�L	�F��ڠ8�>����b�?�ꖖ��繌p��:�"��ګ��gT�S��� ��N�K���H,����1@_\���/4<+��Vmށ[Z,�̞_=S�f�S�(Tv�rt��#+6�UU`�Hv��U
:�+������y8%�)>��͈�l��A����{ !e�N��
	�	�����^�T��ҽ�+
��SΠ�pQ�ES�`͊�W
�?!���j�!`#�b���ķs��PX� f˔AUByq�A�fe.��ϯ}Hu� ��W���Ӷ�
4{��z�k�:�T�.��N2R�1��||zՓȽ0N1� ;v4�¦U��T�&��N�0|����D��q˙���$�hj�g�
bd �ufO"r6�Կⶂ��}�=���/(�H��,�TBr�YK�pP�O��^h.81J��gNH��dWf˂������A�˞iAg�KF; Tlf�%��mȔ���O���8��Yg&[��p?G<��z�}��b����:G�P>����
����1������&�w�� k� �t�
����^r����.�h/r����l)& �(7Id��}��ڸ.K�ժ�5�;��3�~^�ʃ��c���c;Q�1;����qF�{Y��s� �����������w$d�y�=\���j�e�[pM�8.
��NgD m��n�Q�*�g�j�ʖ�������U/��l�UT�.����c�8�M0K�U��t
>�g�l]�^�L��I��B��b��?�{x��yU��xi�He,l��h������v�
K�`ܣ�b7�0;�(�'m�jۼ��^�
�/H#���]s�M�|��$�C|b����A��A�����L�HX�e�Ao|�0��mF[��5Y��@��($V���j���]ފ�FB�OU� ���Z0�:�����M��L�y%�٦w����%�IÆ�8�ʪ�r.J�f
���1~7w�0�{eII�ԑd��w@9ZBc$��Z u�e3���,#��Y�g��3�~�Ǯ�<6-q4��0�,%V:K���� %��r��W�T�����n��G㙳J��90+���?����$J{�m�
���!�c����4�O��6�����.9x���\�@�`"жzu޾ ���N^+���/�����1��P������V��+����$���Ӌ��lD\��>]ҹ���� ��E��%��S4�Ot�e��/?ص��A�żF���Zw�����Pn;6������лaK�Q&�e�E���
�ޯ��Oyb�{�#`���]>\�r+L��s�V���>T�MH�-���c[���9<�h�LW$�p>�&�%'K����j��n�S�]���	�H��g�,��Dcw�.~��|>:
���������
����e:uV�L�����l��z���
ը��n�B�w�ul��H�*�'�O��cV���{���a���
s�UaH �ʅ�����D�e�n�c�_6�Q_�5aU`
���t��	}~@Q�df�(���D�)��A�;��8$g��24dD�/��	���5�W��u��x�C�����h��M�|���*v�N�m�uF��)�Gǋ�~�����'R3y�8�!��A[��>Q���ښj��s�Ck#�P�7�/5(��p�p��W��u�*������b6�^�aDx�c�־q��mso�x
=F�����Hĩ���X��ms>9mV֔;�2�W���,-)m�+?�����mJZ6ӥ��6}N��d���>��Ѝ��i��XWF��.>�n�G�2���g�����au=h��_ ���t�����tz�\�Ϥ�~���˧��<V�bB���L�
��q�_�����0�iGi��$��=Ե����,�W�*�D`���\:!ë���<�/c�+$�0I�i�|�cN��s���v��/VH��Y��D������ �3���.��M�e���ˉ�Vv�e]M2(�8c�{���(�H���3�QZe�0ʸd����N�q�RU����%���]ڋz�j�'�*�;�eC���ԑ#J���9'�͸�gS3ͣ�@!K�j(�����n��_���TM
�~��;	�0��h^���U[�)�ǻ��o�2$���Z�az����9�uBz,L���U��C����VQx�V|Z2�mS���&�x)j}�񭛢�-��x(�!� ��-.�F��M��GfI���W
A��Du-�œ,h��MyV���ˏ�I訆j��@�:̐x��т� I:H�C]�^oԐSs�P���p�O	
70Fll���6b����نN�ޡ���I,�����(���,}�i-����gЛP쇻�F�A\�b-�ޫ۠D`%�?�S<�*+Wm�2�۠�j3ĭؒ[nsԗ���ޚO� �R����y5D7V(7�;�zG���i0t5C�a����7>t�jm�rLa����W�/�3�[��Ns8dgo�εLG����3�F��3���=�m&���+;�$X��Nr��������b�]��\^�=�>v����n������qa+�93�2�����U\�dօ۩q���[|^�Fw�����t]c�Kx� ��&����r�����V�O���%�
��Q&f����l�<��������zmH�45�I� �#^Tv���Q�-���%��~�F�\.��f� -��d�����?��f�n�ڹS�t�B뉲'*L���*������I$���w�F#��������5;��[�λ���m�R�O:�6/���4T�V?t������ގ`՘��9DU��"�gȑN��ԽJ�9�sX����S{�Q��D��h���I[��rvˋ53bc�㠁�0 Fo���ׅ�
2���g��K#caW��E���L ���[�Ĉ�n��ԡ��S�t�)yj�	��.�z�XK�47�n
�����,����J	��=�`��Y��n��.v��!�\�c�z2�V�?_Q3i���>�~'����Ϡ6�Lo��ltV�%�v���/��9h|	kݮY}lA� m��#4�
qri99�/���l�攼��z��Rt��W�*���jf���k���\h��Q� 
�.��Cu��3�D�gWpa~�c6B�ҕ֮�o�$2WOA���ބhl�{P.��W���/�n�N�J��X�'$HX�WcĖ�<f�Y �6������}_�=���5�W�Kc�.�i��c3��3�Cҏ�:,(��'�i���=�3G� ~!$��lc��� �H��AN�z@],uvr*��ڜnbH�<vSC_���bx��;O�%M��02����S�bhS0��ۈ�T;���r���Q�q�D?���df�n�I	}��e3z(/M�*H���
��FwmB�G����0���M���*v`RНd,C��	�Y,�����s��>I�{w�a�~��E�q��c���s�\�a�Y�WȢ���h~�"Tt׷����{v;�S�-��)_���h�Q��1�(g ĔU�\�?LA�,�/�%�5�+�
ŗ��'n��y��Ƹ$?X�
�Q�
CĺTR4��Tz>���A��(c��� ܏�������cm-���#c"��q��El���V���L���<�M��a�`{��)�K�ݪ�j+��
,?V4������L�?����:����SoLs
�N���=p1��w�x�+�c�R����o
�����~��+��.�RR
�*8�t��e1m2#�X��N�bB���tk��:]��,M�B��
P��F\�D��
h��j�+�[�?jf�̏�6F]���;���2�Nl�lV�f��=>�5eB��E����7������s%'&�����Tԟ.
�z/9:��@��<�����߮�P���J��cKm"s�r�MGh�b�4�֨ޡo�!J��⩃�d�������b�͚�Ic�C���m^�����4��ﻑGo�@�`@S�
 >�S-�}�cǤ?��ҩ�5;[g%E�¢�����?��W����?"�V�6�����~y��ǒ&V�������GB��6�`�AQT� J�Ж\/ˏ�4�MKl�po��t��`�Йw`}�q�(�ax�ztqK>ǻR�nz�b$t�!P�4C��gx
�ۈ��r�b9{�)>��ˏ�F��٧J�y��m?�	A$vui[{������z�\�0A 	�������ֻQ�8�!�bٮ���	�;��a�[Ⱥt�f=�(�g&�ه�c�/�3�9��g�w��tP��T%����cd��g
Y������<��dL�&���.37�F[5�`c!�:�l�Y'dV�v����"R��n�W<Ҋx���� �Hd����.8'osN:u	@t��bc?��Dv��
���`R��K;c+rر���P���ĺk�V���Ş�O�{B!-O%�����Ke	�f�t``�f<�LdG���"���:OP��į�N�5P���?\�H,[L|���B��q��7ا��&@H
U��mca�[
o����֓�
l+m��B���-�a��u�NMM$�b�魺�l�Z��]28d�$n�T�c��:�曭;���ձ5A�w�wY�A��D�Я�m,R0ݽK� �Ww";Q������zt��z���S F8�W�=�����%a���� v��:����G�f���X4�q��-�:�ǚ��H����@�����
����c�4-�Yt(��z����z�����S�&��P�n�-#�!,�z�H�8�j�,q�Q�T�{��=��ɽ��v��J��!����k0ZoH��ui�V&h�lGG-?A������Y\V�\�$��lS���V�X� o�&=�(�R��/�.�h���#��R���P�s�9-7S�\�>���
�i��t��SJ�5�a��4�X�hYhN��Q�8���!;�"�� ���t:f��_��
	�y�Cy�io�k�+���Ǐ
�m�Etv}��\z{t,M�!��ԅ���i��R̶�����p�O�9��&�>\} d�� �����,/��96V��y <�E���!DB#Rh�cԷY��_F<?��V�ii�=)�>i����
*X�� �9�� �[�^�A� i������qf\;ܣ����0���Ј>4v�fH��`��W�0�
�0���t\G4PVf�����!e�2O��܇���Z	�D�|�zbX�ɞS�
�8+KNu��5B���������{�}O�e��<�o�®D����
�p-��o��xC� �{|�vµ8l�
tn���!��X�����x�"���Tjߑ���V�d��b׹[���d}�
�dݬ�m�lNx tbq��bѸ�]a��=$�����b�twB�{�7��Lp:���xl@�Ѳ[�ēvl�������ۋ�?���9 5�ܮ=v�3/MB���q`=ւ�
V���xv��4�T�O�2��RU��[I'���5tW?���F>�($��&�Cno2-�)�Y��
,�]�u!r��ݽM-Lo�!�4���3�܉r�!k�57���ϳ��<��[�:��}e!NC'}!�.О���U��'r�+��Q/�'*�4�l��|��n�w���hk٨���W*�dة��� ~�8�Z>&ឮ���M�&�_U��h �}���x#¿r�C%�͓�
�A����\� �S|�n��͆ećg/4�,-�A�x�R��DARҋ�B��}�
Q�V%dNOf,���]�+4:1���ga+���S`��`$��ި��&0��j�hЫ�2ت�j��g�,�W�� .%��vׂ[���z_�Ȍ2yJn�uent+���}�EB찰|}�?Q�c���s��/�s�z"&�h�gR���ZNcnl�U[��ٍ	b����p��?ԋT�xrtZ-rk,
M�_;�T9�$�QK������TC���'6� �Ljj��Q���s�ֿrdt;���r>7�]�V�r_J
f��֭*폠f��$�Z��P���נ���5�1	[�sc�]HdBev���X"\ĶAI2М �'��>E�$i{�@�庶 �F��a����@}�<R,wr�)+��s+Yϱ	oz�(� ^y�7÷wc�壇D=Vz+ᙝ��u�`o���D��B�kW�����İ�FJ���B��b�X�	��d8y\�������
��a����\"�P�0�Ʈ�yT��I��ހG�sk����h�V%��!�HCZ�P�MtAz�%�C�����rånx^���k�*�e��T���F�Rd��O]k�Mʸ����~�d$��b�k��^�-�9��;!4����72}��r\K��
bJT=tъ�S/ᇬo�^���zd����J:��:P��=!"��:��y%�6�v�ab������Ok����s[��.��;����a��j8���қ��٘W�{[�U��4"Ch�&�mn��(��ؠ��-�ݮ�C����������nێ<b���\�P�9Զ����������th���){���*��ѿ/r�0�(�sg�$�
Y�I�5Yc]`I(9-[��書:G��0ذ� �-Pqx,�쏨F�A�����P�M~�-��λcz6��d2��ʛ�ׇ_�-A��N�im�)�IQg�� K���8Ղ;$���B)0��th�@ʮ;��>`Ķ���C_o�� ~'��!O:(�
������v�wS��T�f�!�X����H@9�� V��@e�:Y�W�/;1�)�/V8�n䀂��ӫՂ�F=/�i5����`[,��9���n�'L��c��c����W��/�z���2ۛ�?�h���������.n�^'Q͉���z|��eS�Gc%Y��Lr��gy�uV䎾�×9aO0(�g� |?
���~n�q9r��e��/�pЗ���@dш�>����[$�����m�i����#_�D �*�2�ֶ���@�R����Z��~���Ѷ�-���ξ8M'��x=�Y4��.X䉦��J/��
e����Le�YYG�>1|l�W=t����?C�շ�S�s��hf9�L`���t
�Z,6k i$�R۶�F��!x p;����z2pk�ǡr�4&��I]w�/4e��p'5�\q�Q
�BwΚw8���Y	���O[�p�����q�_��FY{�l�����;C�>&�
�(IS[�
����_|�g�*?z����.!��
���SG���5l�l���v$&m1Z��tK���#JUQ[�U��f$9(�Y!��P��Jmvh�/i�g:�V%%�N���m��2�������͊�̱�Ef6�&�9s��i>Ѭ:¥��v�IEC��^��HpT�t��hQBo� �`�i'퇍R����^�5w{\_v�{C$3"��>y��,�[�e.�ea��ѣ�VO�	���P/����(+�
m�\
;<����=��k߁u� eP�^2m�2����D(`�
~I^_��f��{�2w� �/' ���ц�-�I�cN����C��G}R������!��I�"_jfj?1J��0������6G��ٜ��HzQ̱H����L�5Fl%-v��do�@�d���] ���GO��U��>#��`�ī:��"4m�eȞ����h���p���&��|*��f�8p����:R1��!�tҘ���L�d��y�m~�l��!�{#-���\��wq9�߫�0��2��e�ܥX*_VM�c��+�Z�n�
���V��D�7��xo$!36�TW)��Wv	�������=���5��J�B�R���XG��0O��p�+�01IMǇ�u[i�����N0�q�0��]�a�B�3��?�v�v�ÈY9��3nd@H�I�9G@��v����(V{%W#8��Ғ4:,�����e
��$1[��g��� \ఠF䶏:���)���1��G(��jͪ ��+��n��\�,+s���� *�!{��oup��$Bc8&��E�
�I�����܆ܡ�%͜�t�#�4����o�y�aB>�L����r�� �݁�.��x��e�t���\��X�˖wg6z>(��E�@��u�ҝ3(��!T��&�9��	�U���Į�4�^��;f��(�' �ǌaX�%A��W5�A���~r)*q�_}��̗���=���˭H�Б8s9�p#�8��R�0�>���n�pg==�����.Vu?g{,j�M�n��!���<x!����~��}�Zm�=���E�����}.2�qX�(�q�����ӰYx�H�Gƣ��	+X�4KѰ����9/5�P�lw�t��-��b�Y�r;9�p��U��(�������{��z����+���_�6�J�極��c�W��~\S�@�~�!f掻Y��o#� ���q9���9`9��-cc��a2�5��/� d��2B-����+"�3G��^h��)�n#?]�k�K���f��%��6�H�L��d�\�9~ڧ�s5¡��)���P�R��v�V��0�h0�YD��~�:�Ħ�K$�ԛ兩�~<�H&J�ʷ'��0��T4��@u���L`8>5��{���l�m�8v����͚P~zE[Ӿ�L�@����<�N�����@W�3��- E����>�ԁ"������\/_u[����w�����1�q�t+�IL濢�[��Y��b�.u��
:Ch��| ��֍�4T��Ԡ.���Ξ�1����+@I��u��e���̙+REW�}���J´1�����E��)�2���_�v�
�����j��L��8� ~�Ew�?+��둈�YsM�wl�W=r:R)��2^�Fܳ������(��۟_�z����6�A���S�Ǯ���-���o�G_�-���F���Ȋqj�;�MjN�2���4ƃ�p	�6�U$�D��x�� #}��K	��G+�뀳��.�]��acZU@�0%%%Pe)���9�t-2��Q����Q��}.�� ��o
��QUڱ6(�
�[��A1��r,B���
�����w�(L��R۷�Ӣ��h�O<��l����|k�	��vt+��@ܘ��� Ret�C�6�yj��~�;�u+�\�C�D�ԍ�.�	��Z����ҋ21��і=�p5� �#�t| Q���2��M� "Ec��J&�`'v}F���m�� �o
>C*5&؀ ����������H�K �窮{@Λ��ֵX�d
���5��{Z�β*.7��i":1��[h �ODp��+����zl/�Ph��ε��p�H4|�NB�2ܞ�,��f6t�d>K̜Y?~��aHo��Ԡ�fhA!����H���-��c�WQ
5��ds��.M��8�*֏�GB�nsS�b��P9��P�@8��3�D�9)RY*M	�i�G=�٥ȸ��,�ٺ^�������I>�����c�Ɋ�y��B��t\����C_��Y�e�c:w�Ƕ�B��a�B���`��
$�`O�}D1V�w"K���T��cn�.�
`� P*�V��Cjv�S������`d�� R5</�4���5gi��n����!��3�I�C����Q�Yf��ʯ��!ǁygp�Y��;�F���˷�8Y�5�r8fi���A`q�F�irjO��Yܫ�y�20N4|E$y��c��������?\(���������
����-�XE���s���_�%O%
�����Y���L!�G0��T�xnc��)��m�-ܕu�s NX�-<;���~�G��$��4&t:���/��
�ަ;ӟ���F�<?�Z��T���f� (����z
iY�:gEZ�&�F����T<�����~�#���.���w���6)�/��W��,6|;�{���0���W��kȆoތɴcJ!��PH�H(��L�G���B�QF��av��Y��wG��3�y�C�P\��KXM��՝wⅽ�,K�uX�1�G=�:"���H�;�G��4U��LƑ����%�Ms�I��A��8�,;��'��ҵls|h�+9�;�!�d�Cl���5_Y}����w��0�աM@�Џ�E_��@�VF���qx&-����Ξ�â�P��\��w���}p^��N����MP.^s�ݭ3��ߩ�%*l��q^�v���g��v���\�4�3�!��#��P�#�OӇ���@�`@�˫��y9c�G��N�g�2�dF
WA۱� �W����ʻ߽؀wM��%IX>5��]	4.�ﱕ}�ۋ~9A���#y�{.�T��ׄ<�dۅ!��`͎�h�f�&��Q×��\�p�up��y汱
�[�����t�R~�Yhdw�}�BgI'�����>}M���9��;�S��)�ݟ�� �?�Au���i���0�v�yđ5ܐ���n�hDб�c���Z%��"aL���b�����h
5y��v�c׉CbJa �PJ�������kX!sF�>j�z{*��0�N9��i>T�	g�ed1�a�+���̶D,�|�a�V��S"�R�� �}�<�f��˖��o	BM���zhӎ�2�GT>Hpuu�5�L�����o�G�n�],��m�.{��!O�٬�����|�"��`xr52l��K��D��`>���,��P�WO��)c �>]"�$ؔ�
��u�`I��I��X�܇��}z�����7�����BT�^$j��J1��H1�'"Q��5��T���3���vq<G/jy0�i�yܫ��:���A�W����`�[�����^���kh�;�+��aſ���tY7���R�՟M����x�հ��k��>w�����-:k�qk	��Y��_&�1�B%#�����^;��]�5�z��d���=��[K*FPϺ���Lv#<�s��_�H��q����=�m�m^M��>����4o_�[��8���%���Gb�#���[ ��]�!IN\vN�Y'�O�b��B�3]���J6�A�EKܶA!*���>(�H�!7�����=���%�E�q0���Q��� H����?ۨ�[aҭ��a�����رT�,¡b��Eb@��(�>�v�ɵH=S�<35M׮�Y�0S|�]�ttIhځ�m� ~��n���L�1�4���Q����y�W�*jn��=�oZA���!�h�j#Z�6�CXL�;�S�����'
�p(������tܒ��Lr ��d�%:C�*+�?�H)KHR�kN�r�8|x!�i�|ZL]�&l�xI�c�/8��L�����}�	T]�����b��?�os��"`��d�e��J�"� ����L� \�k�5���F�h3����i]]h���8�K�R�Q"�9�Ðd���`vc��흎�A+���揧�
�;�ۢ7���%#b!�k���i	-{�B��d��_l�V�e�%D����[{Z:[ٰVM��Y)^!�[�|�|
� ��@y3�!�L.� c���>^�ْ:�%i5�E*���y������흇l�@�{�D]`�*Xj=�$A��
�Z����8�q�SP���]�l!��眘���}S`�+O��*:�|y�q9d(�eb�x��Ώ��I�-3��G�zw���Rŝp��q��mْŰ"���V�+��^?�^iX�7:����X����Jv<�J�|Z"���Rk����Rw��}�~io����zK�w��Y�ۻ?�'�c��7��i�hAe���/M-��ѠK�;'p���T�Ns�ћ�-s��Y��8N�1�U�,ޞh��%�SwI��H�`�y���x�>5�����+�l�t.�Ҷa�	���7,�� �[y<�(�O!L�{
�Q�tM��g���VQhQ*DJ��0+��ݠ���w��Zd3���a������[a�����Y��R��m�]���_&r��[�0��>R�	:������ʢIُ	 �:p4'gXm*�o���^$��
@6��Ҧ�R����Bۡr^�K8�Y� �򱱾\,#�k��zFs}V�����r��b���7*��I�U0!h)��+a�1E��Ӷ��j8Q��t���I���0��ХzCv���א�l�5��d���b�D|>e��X����t��>����Y��ʏ��A��i��+̤HH+K��)3������&�V]��ٳ�j���l��B�0 ����pl� �9�$��y/pe�ك0��v���o�s�����~xA���	�S�|�O�6��h� �,��|��	���F�V�<y�L3��Ű0b?�q<�-�l���nnm�OW����Bek��Ƀ����.E"�e��I�Fz���<F�xc}As\3�ܓ
A��kR���q�����o�X�� ��@������b'�zN��P���4u��~��P�����X�,�s�RY[{����H� ����*��ej��cc[̾�̡|���H,�s��	��Vo��d}Ʉ��~���
�ε\�p���d6W
qj�U2��7]%S����7��!m� ���n��b�
$��n�A#��V��9Qy�����a�rB��A�?7ר�@�2��xa�a�|��^=V��4���2���e��!3
|�ylL�	���na�7���[C=,'��?��rf&���J�P�����}A_��fU["g秺�J!�FLwg��K���d�荌�B�jw�]��#���YzN!�]���.	�g7'r�(z�-���O��H�,��R_Au�m��e��f�� Yx�De���ix��}d�!��B@09�;։֦�d&-�b\�&P��ǅ	Ne��"�썃��?6�/w�L�c86��¬��?�3� G��㌜��τ��-LE�ày�ŰM.남%B����t�bB�r�����^]w�(�,!hrgĖ���tCc���ZV �*aHb꺪l(H�W��ED�R>uT�t.	��j_h�m]jo�%?{��Z��JFT$es(0��ɹd^�D���	�#�g��a1����Y)
E<�l*����+�ku)8�l��%�LNZ���.W�1`d�]�h�4�l��\NҌ� 3KˣX*U7	)�[�VL���(�S��N�MK�22�^��Eť�����&e�
&}?-�`u��P�	.�t��w���g�]1kGIr�0�Cr�.)H�g�D����D����>���[���e[RPyYGe^��o`+�Å��F�>��+�ak�����-6�U	�~|���*�1�Q�e`��)�Y�ǲ���A*� ���)*s��e�fd��lǂ�D�9�`�t��TM�dA�DU,x>1Fε�{^�9���V -�d�p`���vF���Z�^��tɔpP��F�Y���В�i����v��q��ce�C'(��'�?���
����,��5�U��$7��E<v��/�\�I.��Gyp���E�/�{���L��_��(��%�	����� �7��K��֯;��� jp��Cj�hqQMw�[�W��q=9P���xV�K�x�v�W9�#i�}R�io��G�,D޷@�ߋݕ ����mT`@z�a}̓���u������m#G��5��p:�J
�O0�vW�W�Vw':A�Y���-,"@��4JX��6��	p���r�u`�A�ڻ�WC�'3͵��&i��n.�r�M�R��m�<�J�(q�����5Kcy1����z'm�MO��������|�xys�l� L�m��7�E{�6X�b�*�7�P7S��.5��0�4��&�~d���V�T�~�:B�X:~�P�j��5�̨�^�	!�����ԕe���Y������1�_�������-2�J�k�.H��1���۔�<�r]����p���Z��WP�Gl&�0ݿ�²zn5�
�R��������)�i $٨n�Fy���p�w�نS���/��b��L���۽-�ނ�o��v8�`��ۄb��t�r䌚j�hׂ��[�U���s��i��ࡈ
5"&��株"Rmk�Y�<����x�bwa���܄��A׿�x�j�P=���#��8A�&LH�iu:� WH�
�v*��Z2��I��x��l1"���=�)��?Ot���BM���oh8
�`6;WV6����_)d���>�c�*v���Y��L�u�p,�̳�I����e�*a�i���1w���LL=d�b
�_���S#���}qT�͢Ň���㈿���JO�Y.���K�^W/̘s��n��`�[B��	��Q�2Q��B���2���8@p�̼E>b��M��9jn4!ߙ�X% �_��Ez���C��n��U�)B���u㎭<��Q4uuS��y��{�'���!�J��m�b�����7
�����&#����m�����$@�|dc58n)�Y�[5:|�����A��)��!�s���&F��x5�;h�N�bh�bX-�D@�!��R�l5���"��*�p�Tudh��iꐱ'���`-K�vP�F �3ɍ�쐂����������[`��E�.���%��m�M[�#Ԟ.)�hn�^`�`6�����݃�{1��۷$��Z���6��l��`���L��\
	�U%n��X����'��<��������M�0��@L.�O-O�����R��W%���.C�	붺���
�)lV�Z�� ��`�i?�4#$�`��v~+z�&�D()�D��=�H���a��<m[�,0ī�@��X��4��p9A�BK�=����VZ9���acXu�O;Q&��i�p9�}`�~���s�
C<X�����g��يr�Y=��:m�a"\�<L�,0�<UekշF{!9�{z�]͝S��b���C�x��ۦi��T3��(1��� EB<��BA��a�(AT���c2���i�?����%�C��I�(�}^b�����o�<�m(�@��Z�{L���ւ�����f#`�ӹ.����=p����	��iґ�֖��d���0�k��z�D`z8V�C�1w���Cng�<y$�����
�����޾����,�1��!��lu_�<m1	��/|p[��ʙ裇q6��j��O�g�p��\(��Tf�طX�hI�[<��d�H�=��(�d�)���S��.�y0���&0~�7Ic`��}�{�`8L�
��%�#Z"E�J�SI�J�6�?���5'�����ۋ�����%Au&5��v֌#%̒�a��J���P}�%":zeg"ȡ����HY���dv6nR��YrB�$tJَp��e��9��DF4AO�A?�����`Q3'��RS��H�C����]��ɛ��CqNW�Qh���.Bc]l����5��
X����$�*�ȵ��bCI�h7Zȹ��>M��$$(�_��(�7Tlt�� �9���
��j (���D�t-h�3;��,�ԯ�?!�ȵ3�c���<�'4��&�c�����hc�a;<i�*;唞���ڌ�1D����f�j��9
�9�	��ЋN�Wbz��X�_����3�����������D�u�#z�r��dб)D���/�J�=�t(Gq�8}:L�M��|;���*Q������)���eQ&�(�`B	���>w
�C��	�I���nx���ΣiI3$ ~!
��tMZ4�Zd�5�h�����d�ܬ�++�?�
~$b��x��}FM`^��-�	U�"��	����
'������]ͱu)9EOR�E�wP*cZ�4��?��λ��'+�O�-ܬ��f_f��4���g��Q"�wO���?�C��VՄPkt�~V��C�T���*궾T۲�:I�/��w�F������YE
�f���)��Â���%��S�H���r6MM߂$3�Tmm��Y���0�ΨI	0�u��aֽ�םV��o�w��|�M.��T����g��<�����iy%��ٜ���[�^9y��C�� h����>���� ����[����u���*Z?@������q����22���0,�~k���MDU�,�MUϨ�%:�)k�Ϫ�e�k.�+k�M`j
���'���%
U���8y�SY/�5����'
�T��F�q�Ԇ s^࿨2�a�v��yʨ�}-�b�^�f�8�{h�\q��B��+9F��(�w,�O���gHW�AŮ1�V2a�kD�a���C��+�%�Q�Pj�ĊS��Z�YG,o�i���G�޻�ZC�z��c�#��X)�s9� �"��?�~�{�>���)�-��U��a���`��SJt�e�������2�}d�f�(���i��j�洷�]C�m7��`7����������BjZZ�!%��i��v�V)�\��� �j����=�����Ͳ�2�F��%�\d���'0^7��y
o��ɲ,�Ѱ�����1�������Ƿ���
�)����ȊJTӇj��P����|/�6�6	�.GP2��F��eW-�DSD��1PT�x
����Q������s"���3��yI��vBd����I9!�V��6$�fY����(�vX���v�T�P~��;@R�W��Z����B�-L���s��:���\���15ʹ���-���GH���R4ʡw�d%�ҝ�f���].��Px���sEVA����n��Yu�&�XA�e�������\��U�x��aÇc�M�܎0������m�J�
�!�:�
���A�ӖͲ�l��|���;���b��b�[���c�#���Q��H�M̈́4�����i�9��z�Y枫��@��hv����A!�y8��1�1�u�\ܬ&�<'�ٛ��ه�w�H���Q8��5$D�7p�喙-�x�s���k8��&w��bM+M]�,��7uv�["H�V]����Z��թ���,2!��4S'��X(5t�2e�:'�t�z��o��rW�[n�d���d��C��GuzVZ`�=Hn�a"[�i�e�E��-
�WRs�1rÍ�@jj:�Mr��1W��(��(͡�HS��vtl�1�'���UV&ݩ����M�u�4IP#zz��.6׳�OZ�b�S�TI��0�/�f7s�s�T��QwE�OsF�^���� ���N�u�ܫ�IBa��!%�T��S�.9(�h�np�r�>IC��pu'%�sۿ)�\�
�qK���E�$yt�n����[����Ά�e�����gȘ	�ᕍڈ1ɻ��º��聇&�~F5o��oRŊ]���n��������-��Ґ,9�d˔�h�B�*�r:!a��R�3V�8�7�	I�o�G2"�&U�����lq�&���"��L������X�,��Nny�����)eZ
S�NQŶ�e%b����ɖ�K J�ѯ���v!ޟ>_�ORB�?�/>�`��!R0b��۶-z��BP�����?ֿ�N���^��" zT��� Z�������Zj-A�v����$��H4�]{K�.S[�u`�Cn��Ƒ9��鬫�zT;O�Q�w7\Oo}�8ŲX��K~q�5JRm�]��S���4����_)~�rO�|�;�8c��bS&:ؤ�3��	V4�X�%K��!�����\��/
YN�T�}8@f��%$�(����w�%YQ5�0-�q=\<|B"bR2r8E�r"������������������G��X��vg��6iV����Ti�la�2F�:z�S��9,C)AF�b�@�\�Ru�dD	�̲����z.`��8�#/V�V�-�5k�9�~3�6B�Ry�$�r#M-�1�f��/����Q��/���:C���Oc�t�-�\�RKb��<?�_���Soi�Ov�t�ߠ:�o]���|+���;
��(�*Ý0����C�y�tB����*�Ƣu�i�3S��|@Yׁ���&��Y�2�3�eg`94�mU"����0l���+��	�&h�G�*�K���"�j��]f).U�K*�|Lk�|��3;�JJU,Ý0�a��'Hp��>Əԁ]�������7��@�(t]~K��E�s�J��>e�re���z�l������-��!�]L-�������2.J|�k�8h4͘ID�Qt����3�
k��Q�>\
s	a�F�I4�wv���"GcK�%Ǵ��^HY4�(��fy|qVfmo|���ƜY��O��߰޷�R�����7��m�ⶲ`v'ߘ�w�*�A���!�9�=�h
������}>�p��֎#�):����"���b:�����F�C�Y�y�V��'��J��}]D�����qxPϣƥ�GÐ�>E"��4����^���Y:������;
���܋[>��� �p�^�80E��\����y ���@���&���0h?:lP3h �0   �{ Z�@�
<
r�M�q�ތq�??㔸Ǔȋ�ك�+
^b���T~j����D�yE#�(ûT���Dx���Yh�0�O�,�Z6.J���sp;f���q�W�m�D�rׁ
D�=RǢ��V�j�Ե���&�B�<�a�ο��|��[�Ŷb�LXS>E��pf��n����^�d�����{�l�1��D��ϥg�*�𤡾ԙ7����Nb�
�Ga7�
�Y�����p���X�~³��ڛH�����:��P�g����c  
</style>
<style>
/*! tailwindcss v4.1.11 | MIT License | https://tailwindcss.com */@layer properties{@supports (((-webkit-hyphens:none)) and (not (margin-trim:inline))) or ((-moz-orient:inline) and (not (color:rgb(from red r g b)))){*,:before,:after,::backdrop{--tw-border-style:solid;--tw-font-weight:initial;--tw-outline-style:solid;--tw-ease:initial;--tw-leading:initial;--tw-shadow:0 0 #0000;--tw-shadow-color:initial;--tw-shadow-alpha:100%;--tw-inset-shadow:0 0 #0000;--tw-inset-shadow-color:initial;--tw-inset-shadow-alpha:100%;--tw-ring-color:initial;--tw-ring-shadow:0 0 #0000;--tw-inset-ring-color:initial;--tw-inset-ring-shadow:0 0 #0000;--tw-ring-inset:initial;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-offset-shadow:0 0 #0000;--tw-rotate-x:initial;--tw-rotate-y:initial;--tw-rotate-z:initial;--tw-skew-x:initial;--tw-skew-y:initial}}}:root,:host{--font-sans:Inter,ui-sans-serif,system-ui,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;--color-interaction:#1e5ae1;--color-primary:var(--color-primary-500);--color-primary-10:#f2f5fd;--color-primary-50:#f2f5fd;--color-primary-100:#d3ceff;--color-primary-200:#a79eff;--color-primary-300:#4031ff;--color-primary-500:#1e0dff;--color-primary-700:#1006b7;--color-primary-900:#0f0780;--color-secondary:var(--color-secondary-500);--color-secondary-100:#ffe8d7;--color-secondary-200:#ffccaf;--color-secondary-300:#ffa987;--color-secondary-500:#ff5038;--color-secondary-700:#b71c22;--color-secondary-900:#7a0a20;--color-success:var(--color-success-500);--color-success-100:#dcfce7;--color-success-200:#b1f694;--color-success-300:#79e35c;--color-success-500:#00a63e;--color-success-700:#00760e;--color-success-900:#004f16;--color-info-500:#1e5ae1;--color-danger:var(--color-danger-500);--color-danger-100:#fef2f2;--color-danger-200:#feaa9a;--color-danger-300:#fd7167;--color-danger-500:#f93827;--color-danger-700:#b40237;--color-danger-900:#78003a;--color-warning-100:#fffbeb;--color-warning-500:#fe9a00;--color-neutral-50:#eef1f2;--color-neutral-100:#f6f6f6;--color-neutral-200:#f9fafb;--color-neutral-250:#e1e4e8;--color-neutral-300:#cfd6dd;--color-neutral-400:#aeb4bd;--color-neutral-500:#828994;--color-neutral-600:#616a7d;--color-neutral-700:#444f68;--color-neutral-800:#2b3653;--color-neutral-900:#1f2124;--text-2xs:.625rem;--text-2xl:1.625rem;--text-3xl:2rem;--text-4xl:2.5rem;--spacing-3xs:calc(var(--spacing)*1.5);--spacing-2xs:calc(var(--spacing)*2);--spacing-xs:calc(var(--spacing)*4);--spacing-sm:calc(var(--spacing)*6);--spacing-md:calc(var(--spacing)*8);--spacing-lg:calc(var(--spacing)*10);--spacing-xl:calc(var(--spacing)*12);--spacing-2xl:calc(var(--spacing)*14);--spacing-3xl:calc(var(--spacing)*16);--font-mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;--color-red-100:oklch(93.6% .032 17.717);--color-red-200:oklch(88.5% .062 18.334);--color-red-700:oklch(50.5% .213 27.518);--color-yellow-100:oklch(97.3% .071 103.193);--color-yellow-200:oklch(94.5% .129 101.54);--color-yellow-700:oklch(55.4% .135 66.442);--color-green-100:oklch(96.2% .044 156.743);--color-green-200:oklch(92.5% .084 155.995);--color-green-700:oklch(52.7% .154 150.069);--color-cyan-100:oklch(95.6% .045 203.388);--color-cyan-200:oklch(91.7% .08 205.041);--color-cyan-700:oklch(52% .105 223.128);--color-blue-100:oklch(93.2% .032 255.585);--color-blue-200:oklch(88.2% .059 254.128);--color-blue-700:oklch(48.8% .243 264.376);--color-slate-400:oklch(70.4% .04 256.788);--color-gray-50:oklch(98.5% .002 247.839);--color-gray-100:oklch(96.7% .003 264.542);--color-gray-200:oklch(92.8% .006 264.531);--color-gray-300:oklch(87.2% .01 258.338);--color-gray-400:oklch(70.7% .022 261.325);--color-gray-600:oklch(44.6% .03 256.802);--color-gray-700:oklch(37.3% .034 259.733);--color-gray-900:oklch(21% .034 264.665);--color-white:#fff;--spacing:.25rem;--container-sm:24rem;--container-lg:32rem;--container-4xl:56rem;--container-5xl:64rem;--text-xs:.75rem;--text-xs--line-height:calc(1/.75);--text-sm:.875rem;--text-sm--line-height:calc(1.25/.875);--text-base:1rem;--text-base--line-height: 1.5 ;--text-lg:1.125rem;--text-lg--line-height:calc(1.75/1.125);--text-xl:1.25rem;--text-xl--line-height:calc(1.75/1.25);--text-2xl--line-height:calc(2/1.5);--text-3xl--line-height: 1.2 ;--text-4xl--line-height:calc(2.5/2.25);--font-weight-normal:400;--font-weight-medium:500;--font-weight-semibold:600;--font-weight-bold:700;--font-weight-extrabold:800;--font-weight-black:900;--leading-normal:1.5;--radius-xs:.125rem;--radius-sm:.25rem;--radius-md:.375rem;--radius-lg:.5rem;--radius-xl:.75rem;--radius-2xl:1rem;--radius-3xl:1.5rem;--radius-4xl:2rem;--ease-out:cubic-bezier(0,0,.2,1);--aspect-video:16/9;--default-transition-duration:.15s;--default-transition-timing-function:cubic-bezier(.4,0,.2,1);--default-font-family:var(--font-sans);--default-mono-font-family:var(--font-mono)}@layer base{:root{--t-w-sidebar:350px;--t-w-sidebar-min:50px;--t-h-top-nav:56px;--t-h-sub-nav:48px}@media (min-width:1600px){:root{--t-w-sidebar:450px}}:root{--t-primary:var(--color-primary);--t-primary-10:var(--color-primary-10);--t-primary-50:var(--color-primary-50);--t-primary-100:var(--color-primary-100);--t-primary-200:var(--color-primary-200);--t-primary-300:var(--color-primary-300);--t-primary-500:var(--color-primary-500);--t-primary-700:var(--color-primary-700);--t-primary-900:var(--color-primary-900);--t-secondary:var(--color-secondary);--t-secondary-50:var(--color-secondary-50);--t-secondary-100:var(--color-secondary-100);--t-secondary-200:var(--color-secondary-200);--t-secondary-300:var(--color-secondary-300);--t-secondary-500:var(--color-secondary-500);--t-secondary-700:var(--color-secondary-700);--t-secondary-900:var(--color-secondary-900);--t-success:var(--color-success);--t-success-50:var(--color-success-50);--t-success-100:var(--color-success-100);--t-success-200:var(--color-success-200);--t-success-300:var(--color-success-300);--t-success-500:var(--color-success-500);--t-success-700:var(--color-success-700);--t-success-900:var(--color-success-900);--t-danger:var(--color-danger);--t-danger-50:var(--color-danger-50);--t-danger-100:var(--color-danger-100);--t-danger-200:var(--color-danger-200);--t-danger-300:var(--color-danger-300);--t-danger-500:var(--color-danger-500);--t-danger-700:var(--color-danger-700);--t-danger-900:var(--color-danger-900);--t-neutral:var(--color-neutral-500);--t-neutral-0:#fff;--t-neutral-25:#f8f9fa;--t-neutral-50:var(--color-neutral-50);--t-neutral-100:var(--color-neutral-100);--t-neutral-200:var(--color-neutral-200);--t-neutral-250:var(--color-neutral-250);--t-neutral-300:var(--color-neutral-300);--t-neutral-400:var(--color-neutral-400);--t-neutral-500:var(--color-neutral-500);--t-neutral-600:var(--color-neutral-600);--t-neutral-700:var(--color-neutral-700);--t-neutral-800:var(--color-neutral-800);--t-neutral-900:var(--color-neutral-900);--t-mono-0:#000;--t-mono-5:#0000000d;--t-mono-10:#0000001a;--t-mono-15:#00000026;--t-mono-25:#00000040;--t-mono-50:#00000080;--t-mono-75:#000000bf;--t-mono-85:#000000d9;--t-mono-90:#000000e6;--t-shadow:2px 12px 16px 0px #1f283d1a;--t-shadow-raised:0px 2px 4px 0px #1f21241f;--t-shadow-overlay:0px 4px 8px 0px #1f212429;--t-shadow-sticky:0px 8px 16px 0px #1f212433;--t-shadow-popout:0px 16px 32px 0px #1f21241f;--t-shadow-bottom:0px -4px 14px 0px #84888e26;--t-ring-primary:0 0 0 3px #0d6efd40;--t-z-dropdown:1000;--t-z-sticky:1020;--t-z-fixed:1030;--t-z-toolbar:1050;--t-z-offcanvas-backdrop:2000;--t-z-offcanvas:2005;--t-z-sidebar:2010;--t-z-modal-backdrop:3000;--t-z-modal:3005;--t-z-popover:4010;--t-z-tooltip:4020;--t-z-toast:5000;-webkit-text-size-adjust:100%;-webkit-tap-highlight-color:transparent}*,:after,:before,::backdrop{box-sizing:border-box;border:0 solid;margin:0;padding:0}::file-selector-button{box-sizing:border-box;border:0 solid;margin:0;padding:0}html,:host{-webkit-text-size-adjust:100%;tab-size:4;line-height:1.5;font-family:var(--default-font-family,ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji");font-feature-settings:var(--default-font-feature-settings,normal);font-variation-settings:var(--default-font-variation-settings,normal);-webkit-tap-highlight-color:transparent}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;-webkit-text-decoration:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,samp,pre{font-family:var(--default-mono-font-family,ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace);font-feature-settings:var(--default-mono-font-feature-settings,normal);font-variation-settings:var(--default-mono-font-variation-settings,normal);font-size:1em}small{font-size:80%}sub,sup{vertical-align:baseline;font-size:75%;line-height:0;position:relative}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}:-moz-focusring{outline:auto}progress{vertical-align:baseline}summary{display:list-item}ol,ul,menu{list-style:none}img,svg,video,canvas,audio,iframe,embed,object{vertical-align:middle;display:block}img,video{max-width:100%;height:auto}button,input,select,optgroup,textarea{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}::file-selector-button{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}:where(select:is([multiple],[size])) optgroup{font-weight:bolder}:where(select:is([multiple],[size])) optgroup option{padding-inline-start:20px}::file-selector-button{margin-inline-end:4px}::placeholder{opacity:1}@supports (not ((-webkit-appearance:-apple-pay-button))) or (contain-intrinsic-size:1px){::placeholder{color:currentColor}@supports (color:color-mix(in lab,red,red)){::placeholder{color:color-mix(in oklab,currentcolor 50%,transparent)}}}textarea{resize:vertical}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-date-and-time-value{min-height:1lh;text-align:inherit}::-webkit-datetime-edit{display:inline-flex}::-webkit-datetime-edit-fields-wrapper{padding:0}::-webkit-datetime-edit{padding-block:0}::-webkit-datetime-edit-year-field{padding-block:0}::-webkit-datetime-edit-month-field{padding-block:0}::-webkit-datetime-edit-day-field{padding-block:0}::-webkit-datetime-edit-hour-field{padding-block:0}::-webkit-datetime-edit-minute-field{padding-block:0}::-webkit-datetime-edit-second-field{padding-block:0}::-webkit-datetime-edit-millisecond-field{padding-block:0}::-webkit-datetime-edit-meridiem-field{padding-block:0}:-moz-ui-invalid{box-shadow:none}button,input:where([type=button],[type=reset],[type=submit]){appearance:button}::file-selector-button{appearance:button}::-webkit-inner-spin-button{height:auto}::-webkit-outer-spin-button{height:auto}[hidden]:where(:not([hidden=until-found])){display:none!important}html,body{scroll-behavior:smooth;background-color:var(--color-white);font-optical-sizing:auto;font-weight:400}input{outline:none}button{cursor:pointer;outline:none}img,svg{display:inline}a{text-decoration:none}}@layer components{.\@page{container:page/inline-size}.container-page{width:100%;margin-inline:auto;padding-inline:1rem}@container page (min-width:40rem){.container-page{width:40rem}}@container page (min-width:64rem){.container-page{width:64rem}}@container page (min-width:90rem){.container-page{width:90rem;padding-inline:2rem}}.alert{margin-bottom:calc(var(--spacing)*4);border-style:var(--tw-border-style);padding:calc(var(--spacing)*4);border-width:1px;border-color:#0000;border-radius:.25rem;position:relative}.alert-heading{color:inherit}.alert-link{--tw-font-weight:var(--font-weight-bold);font-weight:var(--font-weight-bold);color:inherit}.alert-dismissible{padding-right:calc(var(--spacing)*12)}.alert-dismissible .btn-close{top:calc(var(--spacing)*0);right:calc(var(--spacing)*0);z-index:10;padding:calc(var(--spacing)*5);position:absolute}.alert-primary{border-color:var(--color-blue-200);background-color:var(--color-blue-100);color:var(--color-blue-700)}.alert-secondary{border-color:var(--color-gray-200);background-color:var(--color-gray-100);color:var(--color-gray-700)}.alert-success{border-color:var(--color-green-200);background-color:var(--color-green-100);color:var(--color-green-700)}.alert-info{border-color:var(--color-cyan-200);background-color:var(--color-cyan-100);color:var(--color-cyan-700)}.alert-warning{border-color:var(--color-yellow-200);background-color:var(--color-yellow-100);color:var(--color-yellow-700)}.alert-danger{border-color:var(--color-red-200);background-color:var(--color-red-100);color:var(--color-red-700)}.alert-light{border-color:var(--color-gray-100);background-color:var(--color-gray-50);color:var(--color-gray-600)}.alert-dark{border-color:var(--color-gray-400);background-color:var(--color-gray-300);color:var(--color-gray-900)}.bottom-sheet-backdrop{opacity:.7;z-index:var(--t-z-modal-backdrop);background-color:#000;transition:opacity .3s cubic-bezier(.45,1.005,0,1.005);position:fixed;inset:0}.bottom-sheet-backdrop[data-starting-style],.bottom-sheet-backdrop[data-ending-style]{opacity:0}.bottom-sheet-popup{box-sizing:border-box;max-height:95dvh;color:var(--color-gray-900);z-index:var(--t-z-modal);-webkit-user-select:none;user-select:none;background-color:#fff;border-top-left-radius:.625rem;border-top-right-radius:.625rem;outline:none;flex-direction:column;transition:all .25s;display:flex;position:fixed;bottom:0;left:0;right:0}.bottom-sheet-popup[data-starting-style],.bottom-sheet-popup[data-ending-style]{opacity:0;transform:translateY(20%)}.bottom-sheet-body{flex-direction:column;flex-grow:1;padding:0 .75rem .75rem;display:flex;overflow:auto}.bottom-sheet-header{border-top-left-radius:.625rem;border-top-right-radius:.625rem;align-items:center;gap:.5rem;padding:1rem .75rem .625rem;font-size:14px;font-weight:600;display:flex}.bottom-sheet-header:before{content:"";cursor:grab;background-color:#d4d8e8;border-radius:2px;width:40px;height:4px;margin:4px auto;transition:background-color .2s,transform .2s;position:absolute;top:0;left:50%;transform:translate(-50%)}.bottom-sheet-header:hover:before{background-color:#c8c9fd;transform:translate(-50%)scale(1.1)}.bottom-sheet-header:active:before{cursor:grabbing;background-color:var(--t-neutral-600);transform:translate(-50%)scale(1)}.bottom-sheet-title{flex:1 0 auto;display:flex}.bottom-sheet-description{color:var(--color-gray-600);margin:0 0 1.5rem;font-size:1rem;line-height:1.5rem}.breadcrumb{align-items:center;gap:1.25rem;margin:0;padding:0;list-style:none;display:flex;overflow-x:auto}.breadcrumb .breadcrumb-item{--tw-font-weight:var(--font-weight-medium);font-size:.75rem;line-height:1.5;font-weight:var(--font-weight-medium);white-space:nowrap;position:relative}.breadcrumb .breadcrumb-item+.breadcrumb-item:before{content:"";background-image:url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNiIgaGVpZ2h0PSIxNiIgdmlld0JveD0iMCAwIDE2IDE2IiBmaWxsPSJub25lIj48cGF0aCBkPSJNNS45NDA0MyAxMy4yOEwxMC4yODcxIDguOTMzM0MxMC44MDA0IDguNDE5OTcgMTAuODAwNCA3LjU3OTk3IDEwLjI4NzEgNy4wNjY2NEw1Ljk0MDQzIDIuNzE5OTciIHN0cm9rZT0iIzFGMjEyNCIgc3Ryb2tlLXdpZHRoPSIxLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+PC9zdmc+);background-position:50%;background-repeat:no-repeat;background-size:1rem;width:1rem;height:1rem;position:absolute;top:50%;transform:translateY(-50%)translate(-100%)translate(-.125rem)}.btn{--t-btn-color:var(--t-neutral-900);--t-btn-hover-color:var(--t-btn-color);--t-btn-active-color:var(--t-btn-color);--t-btn-border-color:transparent;--t-btn-border-hover-color:var(--t-btn-border-color);--t-btn-border-active-color:var(--t-btn-border-hover-color);--t-btn-bg-color:transparent;--t-btn-bg-hover-color:var(--t-primary-50);--t-btn-bg-active-color:var(--t-primary-50);--t-btn-focus-shadow:var(--t-neutral-200);--t-btn-padding-x:.5rem;--t-btn-padding-y:.375rem;color:var(--t-btn-color);background-color:var(--t-btn-bg-color);padding:var(--t-btn-padding-y)var(--t-btn-padding-x);white-space:nowrap;cursor:pointer;-webkit-user-select:none;user-select:none;border:1px solid #0000;border-radius:.25rem;justify-content:center;align-items:center;gap:.25rem;font-family:inherit;font-size:.75rem;font-weight:500;line-height:1.125rem;display:inline-flex}.btn.rounded-full:not(.icon){padding-left:calc(var(--t-btn-padding-x) + .25rem);padding-right:calc(var(--t-btn-padding-x) + .25rem)}.btn.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.btn.outlined,.btn:focus-visible{border-color:var(--t-btn-border-color);outline:none}.btn:hover:not(:disabled):not([disabled]):not(:active):not(.active){color:var(--t-btn-hover-color);border-color:var(--t-btn-border-hover-color);background-color:var(--t-btn-bg-hover-color)}.btn:focus-visible:not(:disabled){box-shadow:0 0 0 2px var(--t-btn-focus-shadow)}.btn:active:not(:disabled),.btn.active:not(:disabled){color:var(--t-btn-active-color);border-color:var(--t-btn-border-active-color);background-color:var(--t-btn-bg-active-color)}.btn:disabled{--t-btn-color:var(--t-neutral-400);cursor:not-allowed}.btn:disabled.outlined{--t-btn-border-color:var(--t-neutral-400)}.btn.outlined{--t-btn-active-color:#fff;--t-btn-border-color:var(--t-neutral-900);--t-btn-bg-hover-color:var(--t-mono-5);--t-btn-bg-active-color:var(--t-neutral-900)}.btn.btn-light{--t-btn-color:var(--t-primary);--t-btn-bg-color:var(--t-primary-50);--t-btn-bg-hover-color:var(--t-primary-50);--t-btn-bg-active-color:#d0d3da}@supports (color:color-mix(in lab,red,red)){.btn.btn-light{--t-btn-bg-active-color:color-mix(in srgb,#f2f5fd 84%,var(--color-neutral-900))}}.btn.btn-light.outlined{--t-btn-border-color:var(--t-neutral-300);--t-btn-bg-color:#fff;--t-btn-color:var(--t-neutral-900);--t-btn-bg-hover-color:var(--t-primary-50);--t-btn-hover-color:var(--t-neutral-900);--t-btn-border-active-color:var(--t-primary-300);--t-btn-active-color:var(--t-primary-500);--t-btn-bg-active-color:#1e5ae11a}@supports (color:color-mix(in lab,red,red)){.btn.btn-light.outlined{--t-btn-bg-active-color:color-mix(in oklab,var(--color-interaction)10%,transparent)}}.btn.btn-light.outlined:disabled{--t-btn-bg-hover-color:var(--t-neutral-200);--t-btn-color:var(--t-neutral-300)}.btn.btn-dark{--t-btn-color:#fff;--t-btn-bg-color:var(--t-neutral-900);--t-btn-bg-hover-color:var(--t-neutral-700);--t-btn-bg-active-color:var(--t-neutral-900)}.btn.btn-dark.outlined{--t-btn-color:var(--t-neutral-900);--t-btn-active-color:#fff;--t-btn-border-color:var(--t-neutral-900);--t-btn-border-active-color:var(--t-neutral-900);--t-btn-bg-color:#fff;--t-btn-bg-hover-color:var(--t-neutral-200)}.btn.btn-dark:disabled{--t-btn-bg-color:var(--t-neutral-200);--t-btn-bg-hover-color:var(--t-neutral-200);--t-btn-bg-active-color:var(--t-neutral-200)}.btn.btn-dark:disabled.outlined{opacity:.35}.btn.btn-link{--t-btn-bg-color:transparent;--t-btn-bg-hover-color:transparent;--t-btn-bg-active-color:transparent;--t-btn-color:var(--t-neutral-400);--t-btn-hover-color:var(--t-neutral-900);--t-btn-active-color:var(--t-neutral-900);text-decoration:underline}.btn.btn-link-danger{--t-btn-bg-color:transparent;--t-btn-bg-hover-color:transparent;--t-btn-bg-active-color:transparent;--t-btn-hover-color:var(--t-danger);--t-btn-active-color:var(--t-danger-700);text-decoration:underline}.btn.btn-primary{--t-btn-color:#fff;--t-btn-bg-color:var(--t-primary);--t-btn-bg-hover-color:var(--t-primary-300);--t-btn-bg-active-color:var(--t-primary-700);--t-btn-focus-shadow:var(--t-primary-100)}.btn.btn-primary.outlined{--t-btn-color:var(--t-primary);--t-btn-active-color:#fff;--t-btn-border-color:var(--t-primary);--t-btn-border-active-color:var(--t-primary-700);--t-btn-bg-color:#fff;--t-btn-bg-hover-color:var(--t-primary-50)}.btn.btn-primary:disabled{--t-btn-bg-color:var(--t-primary-100);--t-btn-bg-hover-color:var(--t-primary-100);--t-btn-bg-active-color:var(--t-primary-100)}.btn.btn-primary:disabled.outlined{opacity:.35}.btn.btn-secondary{--t-btn-color:#fff;--t-btn-bg-color:var(--t-secondary-500);--t-btn-bg-hover-color:var(--t-secondary-700);--t-btn-bg-active-color:var(--t-secondary-900)}.btn.btn-secondary.outlined{--t-btn-color:var(--t-secondary-500);--t-btn-active-color:#fff;--t-btn-border-color:var(--t-secondary-700);--t-btn-border-active-color:var(--t-secondary-700);--t-btn-bg-color:#fff;--t-btn-bg-hover-color:var(--t-secondary-200)}.btn.btn-secondary:disabled{--t-btn-bg-color:var(--t-secondary-200);--t-btn-bg-hover-color:var(--t-secondary-200);--t-btn-bg-active-color:var(--t-secondary-200)}.btn.btn-secondary:disabled.outlined{opacity:.35}.btn.btn-success{--t-btn-color:#fff;--t-btn-bg-color:var(--t-success);--t-btn-bg-hover-color:var(--t-success-700);--t-btn-bg-active-color:var(--t-success-900);--t-btn-focus-shadow:var(--t-success-100)}.btn.btn-success.outlined{--t-btn-color:var(--t-success);--t-btn-active-color:#fff;--t-btn-border-color:var(--t-success);--t-btn-border-active-color:var(--t-success-700);--t-btn-bg-color:#fff;--t-btn-bg-hover-color:var(--t-success-100)}.btn.btn-success:disabled{--t-btn-bg-color:var(--t-success-100);--t-btn-bg-hover-color:var(--t-success-100);--t-btn-bg-active-color:var(--t-success-100)}.btn.btn-success:disabled.outlined{opacity:.35}.btn.btn-danger{--t-btn-color:#fff;--t-btn-bg-color:var(--t-danger);--t-btn-bg-hover-color:var(--t-danger-300);--t-btn-bg-active-color:var(--t-danger-700);--t-btn-focus-shadow:var(--t-danger-100)}.btn.btn-danger.outlined{--t-btn-color:var(--t-danger);--t-btn-active-color:#fff;--t-btn-border-color:var(--t-danger);--t-btn-border-active-color:var(--t-danger-700);--t-btn-bg-color:#fff;--t-btn-bg-hover-color:var(--t-danger-100)}.btn.btn-danger:disabled{--t-btn-bg-color:var(--t-danger-100);--t-btn-bg-hover-color:var(--t-danger-100);--t-btn-bg-active-color:var(--t-danger-100)}.btn.btn-danger:disabled.outlined{opacity:.35}.btn.btn-ghost{--t-btn-active-color:var(--t-primary-500)}.form-control-root{--t-input-padding-x:.5rem;--t-input-padding-y:.375rem;--t-input-lh:1.125rem;--t-input-fs:.75rem;--t-input-icon-size:1.25rem;width:100%;font-size:var(--t-input-fs);flex-direction:column;gap:.25rem;display:flex;position:relative;line-height:var(--t-input-lh)!important;border:none!important}.form-control-root.prefix{width:100%;display:flex}@media (min-width:80rem){.form-control-root.prefix{width:100px}}.form-control-root.prefix{flex-shrink:0}.form-control-root .icon-start,.form-control-root .icon-end{top:calc(var(--t-input-padding-y) + var(--t-input-lh)/2 + 1px);width:var(--t-input-icon-size);height:var(--t-input-icon-size);cursor:pointer;color:var(--color-neutral-400);position:absolute;transform:translateY(-50%)}:is(.form-control-root .icon-start,.form-control-root .icon-end):hover{color:var(--color-neutral-900)}.form-control-root .icon-start{left:calc(var(--t-input-padding-x)*.75 + .375rem)}.form-control-root .icon-end{right:calc(var(--t-input-padding-x)*.75 + .375rem)}.form-control-root.invalid>.form-control{border-color:var(--t-danger-400);color:var(--t-danger)}.form-control-root.invalid>.form-control::placeholder{color:var(--t-danger-300)}.form-control-root.invalid>.form-control:hover,.form-control-root.invalid>.form-control:focus-visible{border-color:var(--t-danger)}.form-control-root.invalid>.form-control:not([readonly]):focus-visible{z-index:1;box-shadow:0 0 0 3px #fb042140}.form-control-root.form-control-sm{--t-input-padding-x:.5rem;--t-input-padding-y:.25rem;--t-input-lh:1.125rem;--t-input-fs:.75rem;font-weight:500}.form-control-root.form-control-lg{--t-input-padding-x:.5rem;--t-input-padding-y:.5rem;--t-input-lh:1.125rem;--t-input-fs:.75rem;font-weight:500}.form-control-root.form-control-xl{--t-input-padding-x:.75rem;--t-input-padding-y:.5rem;--t-input-lh:1.375rem;--t-input-fs:.875rem;border-radius:.5rem}.form-control-root.form-control-2xl{--t-input-padding-x:1rem;--t-input-padding-y:.625rem;--t-input-lh:1.625rem;--t-input-fs:.875rem;border-radius:.5rem;font-weight:500}.form-control-root.form-control-3xl{--t-input-padding-x:1rem;--t-input-padding-y:.875rem;--t-input-lh:1.625rem;--t-input-fs:1rem;--t-input-icon-size:1.375rem;border-radius:.5rem;font-weight:500}.form-control{padding:var(--t-input-padding-y)var(--t-input-padding-x);font-family:inherit;line-height:var(--t-input-lh);border:1px solid var(--t-neutral-300);color:var(--t-neutral-900);appearance:none;background-clip:padding-box;border-radius:.5rem;outline:none;width:100%;transition:border-color .15s ease-in-out,box-shadow .15s ease-in-out}.form-control::placeholder{color:var(--t-neutral-300)}.form-control:hover:not(:disabled):not([disabled]),.form-control:focus-visible:not(:disabled):not([disabled]){border-color:var(--t-primary-300)}.form-control:focus-visible:not([readonly]):not(:disabled):not([disabled]){box-shadow:var(--t-ring-primary)}.form-control.form-control-success>.form-control{background-color:var(--t-success-100);border-color:var(--t-success-400)}.form-control.form-control-success>.form-control::placeholder{color:var(--t-success-300)}.form-control.form-control-success>.form-control:hover,.form-control.form-control-success>.form-control:focus-visible{border-color:var(--t-success-500)}.form-control.form-control-success>.form-control:not([readonly]):focus-visible{box-shadow:0 0 0 3px #79e35c40}.form-control.rounded-full{padding-left:calc(var(--t-input-padding-x) + .25rem);padding-right:calc(var(--t-input-padding-x) + .25rem);border-radius:50rem}.form-control-root.addon-start .form-control{padding-left:calc(var(--t-input-padding-x) + var(--t-input-lh) + .5rem)}.form-control-root.addon-end .form-control{padding-right:calc(var(--t-input-padding-x) + var(--t-input-lh) + .5rem)}.form-label{font-size:12px;font-weight:600;line-height:1rem}.form-label~.icon-start,.form-label~.icon-end{top:calc(var(--t-input-padding-y) + var(--t-input-lh)/2 + 1.25rem + 1px)}.form-help-text{color:var(--t-neutral-300);cursor:default;font-size:12px;font-weight:500;line-height:1rem}.invalid-feedback{background-color:var(--t-danger);color:#fff;border-radius:.25rem;padding:0 .5rem;font-size:.75rem;line-height:1.375rem;display:inline-flex}.link-primary{color:var(--t-primary);cursor:pointer;text-decoration:none}.link-primary:hover,.link-primary:focus{color:var(--t-primary-700)}.link-light{color:var(--t-neutral-500);cursor:pointer;text-decoration:none}.link-light:hover,.link-light:focus{color:var(--t-neutral-900)}.link-dark{color:var(--t-neutral-900);cursor:pointer;text-decoration:none}.link-dark:hover,.link-dark:focus{color:var(--t-primary)}.spinner-loader path:nth-child(2){transform-origin:50%;animation:2s linear infinite spin}.menu-popup{border:1px solid var(--t-neutral-300);box-sizing:border-box;transform-origin:var(--transform-origin);background-color:canvas;border-radius:.375rem;outline:none;flex-direction:column;gap:1px;min-width:150px;padding-block:.25rem;transition:transform .15s,opacity .15s;display:flex}.menu-popup[data-starting-style],.menu-popup[data-ending-style]{opacity:0;transform:scale(.9)}.menu-item{cursor:default;-webkit-user-select:none;user-select:none;cursor:pointer;padding-block:.5rem;border-radius:.375rem;outline:0;align-items:center;gap:.5rem;width:100%;min-width:10rem;padding-left:1rem;padding-right:1rem;font-size:12px;font-weight:500;line-height:1.5;display:flex}.menu-item[data-highlighted]{z-index:0;position:relative}.menu-item[data-highlighted]:before{content:"";z-index:-1;background-color:var(--t-primary-50);border-radius:.25rem;position:absolute;inset-block:0;inset-inline:.25rem}.menu-item.menu-danger{color:var(--t-danger)}.menu-item.menu-danger[data-highlighted]{color:#fff}.menu-item.menu-danger[data-highlighted]:before{background-color:var(--t-danger)}.menu-separator{background-color:var(--t-neutral-300);height:1px;margin:2px .25rem}.menu-group{flex-direction:column;gap:.25rem;display:flex}.menu-group-label{letter-spacing:0;padding-top:.25rem;padding-left:1rem;padding-right:1rem;font-size:14px;font-weight:600;line-height:1.5}.modal{top:calc(var(--spacing)*0);left:calc(var(--spacing)*0);--tw-outline-style:none;width:100%;height:100%;z-index:var(--t-z-modal-backdrop);outline-style:none;flex-direction:column;display:flex;position:fixed;overflow:hidden auto}.modal-dialog{pointer-events:none;width:100%;padding:calc(var(--spacing)*2);outline-style:var(--tw-outline-style);transition-property:all;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration));--tw-ease:var(--ease-out);transition-timing-function:var(--ease-out);z-index:var(--t-z-modal);outline-width:0;transition-duration:.3s;display:flex;position:relative}.modal-dialog[data-nested-dialog-open] .modal-content:after{content:"";border-radius:inherit;background-color:#0009;position:absolute;inset:-1px}.modal-dialog[data-nested-dialog-open] .modal-close{display:none}.modal-dialog[data-starting-style],.modal-dialog[data-ending-style]{opacity:0;transform:translateY(2rem)scale(.97)}@media (prefers-reduced-motion:reduce){.modal .modal-dialog{transition-property:none}}.modal-content{pointer-events:auto;background-color:var(--color-white);--tw-outline-style:none;background-clip:padding-box;border-radius:1.5rem;outline-style:none;flex-direction:column;width:100%;display:flex;position:relative}.modal-backdrop{inset:calc(var(--spacing)*0);width:100vw;height:100vh;z-index:var(--t-z-modal-backdrop);opacity:.8;background-color:#000;transition:opacity .3s cubic-bezier(.45,1.005,0,1.005);position:fixed}.modal-backdrop[data-starting-style]{transition:opacity .15s cubic-bezier(.45,1.005,0,1.005)}.modal-backdrop[data-starting-style],.modal-backdrop[data-ending-style]{opacity:0}.modal-header{padding-inline:var(--spacing-sm);padding-top:var(--spacing-xs);padding-bottom:var(--spacing-2xs);font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height));--tw-font-weight:var(--font-weight-medium);font-weight:var(--font-weight-medium);border-top-left-radius:.25rem;border-top-right-radius:.25rem;flex-shrink:0;align-items:center;display:flex}.modal-title{margin-bottom:calc(var(--spacing)*0);--tw-leading:var(--leading-normal);line-height:var(--leading-normal)}.modal-body{padding:var(--spacing-sm);flex:auto;position:relative}.modal-header+.modal-body{padding-top:calc(var(--spacing)*0)}.modal-footer{justify-content:flex-end;align-items:center;gap:calc(var(--spacing)*2);padding-inline:calc(var(--spacing)*6);padding-block:calc(var(--spacing)*2);flex-wrap:wrap;flex-shrink:0;display:flex;position:sticky;bottom:0}.modal-close{z-index:10;padding:calc(var(--spacing)*2);cursor:pointer;outline-style:var(--tw-outline-style);color:var(--color-neutral-600);border-radius:3.40282e38px;outline-width:0;display:flex}@media (hover:hover){.modal-close:hover{background-color:var(--color-neutral-200);color:var(--color-neutral-900)}}.modal-close:focus{color:var(--color-neutral-900)}.modal-close{position:absolute;top:.5rem;right:1rem}.modal-close:focus-visible{box-shadow:0 0 0 2px var(--color-neutral-300)}@media (min-width:40rem){.modal-dialog{padding-block:calc(var(--spacing)*7);max-width:var(--container-lg);margin-inline:auto}.modal-sm .modal-dialog{max-width:var(--container-sm)}}@media (min-width:64rem){.modal-lg .modal-dialog,.modal-xl .modal-dialog{max-width:var(--container-4xl)}}@media (min-width:80rem){.modal-xl .modal-dialog{max-width:var(--container-5xl)}}.modal-dialog-scrollable{max-height:calc(100dvh - 2rem)}.modal-dialog-scrollable .modal-content{max-height:100%}.modal-dialog-scrollable .modal-body{overflow:auto}.modal-dialog-centered{align-items:center;margin-block:auto}.modal-full .modal-dialog{flex-direction:column-reverse;width:100dvw;max-width:none;height:100dvh;padding:0;display:flex}.modal-full .modal-content{border-radius:0;height:100dvh}.modal-full .modal-content .modal-body{overflow-y:auto}.number-field{flex-direction:column;align-items:start;gap:.25rem;display:flex}.number-field-scrub-area{cursor:ew-resize;-webkit-user-select:none;user-select:none;font-weight:700}.number-field-scrub-area-cursor{filter:drop-shadow(0 1px 1px #0008)}.number-field-group{display:flex}.number-field-label{cursor:ew-resize}.number-field-input{text-align:center;font-variant-numeric:tabular-nums;min-width:6rem}.select{--t-input-padding-x:.5rem;--t-input-padding-y:.375rem;--t-input-lh:1.125rem;box-sizing:border-box;height:calc(var(--t-input-lh) + (var(--t-input-padding-y)*2));padding:var(--t-input-padding-y)var(--t-input-padding-x);border:1px solid var(--t-neutral-300);font-family:inherit;font-size:.875rem;line-height:var(--t-input-lh);color:var(--t-neutral-900);cursor:default;-webkit-user-select:none;user-select:none;border-radius:.375rem;outline:0;justify-content:space-between;align-items:center;gap:.75rem;min-width:9rem;margin:0;display:flex}@media (hover:hover){.select:hover{background-color:var(--t-neutral-100)}}.select:active,.select[data-popup-open]{background-color:var(--t-neutral-100)}.select:focus-visible{outline:2px solid var(--t-primary-300);outline-offset:-1px}.select.select-sm{--t-input-padding-x:.5rem;--t-input-padding-y:.25rem;--t-input-lh:1.125rem;font-size:.75rem;font-weight:500}.select.select-lg{--t-input-padding-x:.75rem;--t-input-padding-y:.5rem;--t-input-lh:1.125rem;font-size:.875rem;font-weight:500}.select.select-xl{--t-input-padding-x:1rem;--t-input-padding-y:.625rem;--t-input-lh:1.125rem;border-radius:.5rem;font-size:1rem;font-weight:500}.select.select-2xl{--t-input-padding-x:1rem;--t-input-padding-y:.75rem;--t-input-lh:1.375rem;border-radius:.5rem;font-size:1rem;font-weight:500}.select.select-3xl{--t-input-padding-x:1rem;--t-input-padding-y:1rem;--t-input-lh:1.375rem;border-radius:.5rem;font-size:1.125rem;font-weight:500}.select.rounded-full{padding-left:calc(var(--t-input-padding-x) + .25rem);padding-right:calc(var(--t-input-padding-x) + .25rem);border-radius:50rem}.select.addon-start{padding-left:calc(var(--t-input-padding-x) + var(--t-input-lh) + .5rem)}.select.addon-end{padding-right:calc(var(--t-input-padding-x) + var(--t-input-lh) + .5rem)}.select-icon{display:flex}.select-popup{box-sizing:border-box;color:var(--t-neutral-900);transform-origin:var(--transform-origin);max-height:var(--available-height);background-color:canvas;border-radius:.375rem;padding-block:.25rem;transition:transform .15s,opacity .15s;overflow-y:auto}.select-popup[data-starting-style],.select-popup[data-ending-style]{opacity:0;transform:scale(.9)}.select-popup[data-side=none]{opacity:1;transition:none;transform:none}@media (prefers-color-scheme:light){.select-popup{outline:1px solid var(--t-neutral-200);box-shadow:0 10px 15px -3px var(--t-neutral-200),0 4px 6px -4px var(--t-neutral-200)}}@media (prefers-color-scheme:dark){.select-popup{outline:1px solid var(--t-neutral-300);outline-offset:-1px}}.select-arrow{display:flex}.select-arrow[data-side=top]{bottom:-8px;rotate:180deg}.select-arrow[data-side=bottom]{top:-8px;rotate:none}.select-arrow[data-side=left]{right:-13px;rotate:90deg}.select-arrow[data-side=right]{left:-13px;rotate:-90deg}.select-arrow-fill{fill:canvas}@media (prefers-color-scheme:light){.select-arrow-outer-stroke{fill:var(--t-neutral-200)}}@media (prefers-color-scheme:dark){.select-arrow-inner-stroke{fill:var(--t-neutral-300)}}.select-item{box-sizing:border-box;min-width:var(--anchor-width);cursor:default;-webkit-user-select:none;user-select:none;padding-block:.5rem;outline:0;grid-template-columns:.75rem 1fr;align-items:center;gap:.5rem;padding-left:.625rem;padding-right:1rem;scroll-margin-block:1rem;font-size:.875rem;line-height:1rem;display:grid}[data-side=none] .select-item{min-width:calc(var(--anchor-width) + 1rem);padding-right:3rem;font-size:1rem}.select-item[data-highlighted]{z-index:0;color:var(--t-neutral-50);position:relative}.select-item[data-highlighted]:before{content:"";z-index:-1;background-color:var(--t-neutral-900);border-radius:.25rem;position:absolute;inset-block:0;inset-inline:.25rem}.select-item-indicator{grid-column-start:1}.select-item-indicator-icon{width:.75rem;height:.75rem;display:block}.select-item-text{grid-column-start:2}.select-scroll-arrow{z-index:1;text-align:center;cursor:default;background:canvas;border-radius:.375rem;justify-content:center;align-items:center;width:100%;height:1rem;font-size:.75rem;display:flex}.select-scroll-arrow:before{content:"";width:100%;height:100%;position:absolute;left:0}.select-scroll-arrow[data-direction=up]:before{top:-100%}.select-scroll-arrow[data-direction=down]{bottom:0}.select-scroll-arrow[data-direction=down]:before{bottom:-100%}.skeleton{background-color:var(--t-neutral-100);background-image:linear-gradient(90deg,#fff0,#fff,#fff0);background-position:-80px 0;background-repeat:no-repeat;background-size:80px 100%;animation:1s infinite shine}@keyframes shine{to{background-position:right -80px top 0}}.switch{appearance:none;border:1px solid var(--t-neutral-300);background-color:#fff;background-image:url('data:image/svg+xml;utf8,<svg viewBox="-4 -4 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle r="3" fill="%23CFD6DD"/></svg>');background-position:0;background-repeat:no-repeat;background-size:contain;border-radius:1.5em;flex-shrink:0;width:3rem;height:1.5rem;margin:0;transition:all .3s ease-in-out}.switch:hover:not(:disabled):not(.disabled):not(:checked){border:1px solid var(--t-neutral-300);background-color:var(--t-primary-50);cursor:pointer;background-image:url('data:image/svg+xml;utf8,<svg viewBox="-4 -4 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle r="3" fill="%23CFD6DD"/></svg>')}.switch:checked{border-color:var(--t-neutral-300);background-color:var(--t-primary-50);background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%231e0dff'/></svg>");background-position:100%}.switch.disabled,.switch:disabled{background-color:var(--t-neutral-100);background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%23CFD6DD'/></svg>")}.switch.primary:hover:not(:disabled):not(.disabled):not(:checked){border-color:var(--t-primary-300);cursor:pointer;background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%237a6dff'/></svg>")}.switch.primary:focus,.switch.primary:focus-visible{border-color:var(--t-primary-300)}.switch.primary:focus:not(:hover):not(:checked),.switch.primary:focus-visible:not(:hover):not(:checked){background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%23a79eff'/></svg>")}.switch.primary:checked{border-color:var(--t-primary-300);background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%231E0DFF'/></svg>")}.table{--t-table-color-type:initial;--t-table-bg-type:initial;--t-table-color-state:initial;--t-table-bg-state:initial;--t-table-color:var(--t-neutral-900);--t-table-bg:#fff;--t-table-border-color:var(--t-neutral-300);--t-table-accent-bg:transparent;--t-table-striped-color:var(--t-table-color);--t-table-striped-bg:#cfd6dd0d;--t-table-active-color:var(--t-table-color);--t-table-active-bg:#cfd6dd1a;--t-table-hover-color:var(--t-table-color);--t-table-hover-bg:#cfd6dd13;--t-table-border-width:1px;vertical-align:top;width:100%;margin-bottom:1rem}.table>:not(caption)>*>*{color:var(--t-table-color-state,var(--t-table-color-type,var(--t-table-color)));background-color:var(--t-table-bg);border-color:var(--t-table-border-color);border-bottom-width:var(--t-table-border-width);box-shadow:inset 0 0 0 9999px var(--t-table-bg-state,var(--t-table-bg-type,var(--t-table-accent-bg)));padding:.5rem}.table>tbody{vertical-align:inherit}.table>thead{vertical-align:bottom}.table th,.table td{text-align:start}.table th{font-weight:600}.table-group-divider{border-top:calc(var(--t-table-border-width)*2)solid currentcolor}.caption-top{caption-side:top}.table-sm>:not(caption)>*>*{padding:.5rem-sm}.table-bordered>:not(caption)>*{border-width:var(--t-table-border-width)0}.table-bordered>:not(caption)>*>*{border-width:0 var(--t-table-border-width)}.table-borderless>:not(caption)>*>*{border-bottom-width:0}.table-borderless>:not(:first-child){border-top-width:0}.table-striped>tbody>tr:nth-of-type(odd)>*,.table-striped-columns>:not(caption)>tr>:nth-child(2n){--t-table-color-type:var(--t-table-striped-color);--t-table-bg-type:var(--t-table-striped-bg)}.table-active{--t-table-color-state:var(--t-table-active-color);--t-table-bg-state:var(--t-table-active-bg)}.table-hover>tbody>tr:hover>*{--t-table-color-state:var(--t-table-hover-color);--t-table-bg-state:var(--t-table-hover-bg)}.tabs .tabs-list{z-index:0;box-shadow:inset 0 -1px var(--t-neutral-300);gap:.25rem;padding-inline:.25rem;display:flex;position:relative}.tabs .tabs-tab{appearance:none;color:var(--t-neutral-900);-webkit-user-select:none;user-select:none;white-space:nowrap;word-break:keep-all;background:0 0;border:0;outline:none;justify-content:center;align-items:center;height:2rem;margin:0;padding-block:0;padding-inline:.5rem;font-family:inherit;font-size:.875rem;font-weight:400;line-height:1.25rem;display:flex}.tabs .tabs-tab[data-selected]{color:var(--t-primary-500)}@media (hover:hover){.tabs .tabs-tab:hover{color:var(--t-primary-500)}}.tabs .tabs-tab:focus-visible{position:relative}.tabs .tabs-tab:focus-visible:before{content:"";background-color:var(--t-neutral-100);z-index:-1;border-radius:.25rem;outline:none;position:absolute;inset:.25rem 0}.tabs .tabs-indicator{z-index:-1;translate:var(--active-tab-left)-50%;width:var(--active-tab-width);background-color:var(--t-primary-500);border-radius:.25rem .25rem 0 0;height:3px;transition-property:translate,width;transition-duration:.2s;transition-timing-function:ease-in-out;position:absolute;bottom:-1px;left:0}.tabs .tabs-panel{outline:none;margin-top:2px;padding:.25rem}.tabs .tabs-panel:focus-visible{outline:2px solid var(--t-primary-100);outline-offset:-1px;border-radius:.25rem}.tabs .tabs-panel[hidden]{display:none}.toast{--tw-shadow:0 25px 50px -12px var(--tw-shadow-color,#00000040);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow);--gap:.75rem;box-sizing:border-box;background:var(--color-gray-50);color:var(--color-gray-900);-webkit-user-select:none;user-select:none;cursor:default;width:100%;z-index:calc(1000 - var(--toast-index));transform:translate(var(--toast-swipe-movement-x))translateY(calc(var(--toast-swipe-movement-y) + (min(var(--toast-index),10)*20%)))scale(max(0,1 - (var(--toast-index)*.1)));background-clip:padding-box;border-radius:.25rem;margin:0 0 0 auto;padding:.75rem 1rem;font-size:14px;font-weight:500;line-height:22px;transition:transform .5s cubic-bezier(.22,1,.36,1),opacity .5s;position:absolute;bottom:0;left:auto;right:0;box-shadow:0 2px 10px #0000001a;--offset-y:calc(var(--toast-offset-y) + (var(--toast-index)*var(--gap)) + var(--toast-swipe-movement-y))!important}.toast:after{top:100%}.toast[data-expanded]{transform:translate(var(--toast-swipe-movement-x))translateY(var(--offset-y))}.toast[data-starting-style],.toast[data-ending-style]{transform:translateY(-150%)}.toast[data-limited],.toast[data-ending-style]{opacity:0}.toast[data-ending-style][data-swipe-direction=up]{transform:translateY(calc(var(--toast-swipe-movement-y) - 150%))}.toast[data-ending-style][data-swipe-direction=left]{transform:translate(calc(var(--toast-swipe-movement-x) - 150%))translateY(var(--offset-y))}.toast[data-ending-style][data-swipe-direction=right]{transform:translate(calc(var(--toast-swipe-movement-x) + 150%))translateY(var(--offset-y))}.toast[data-ending-style][data-swipe-direction=down]{transform:translateY(calc(var(--toast-swipe-movement-y) + 150%))}.toast:after{content:"";width:100%;height:calc(var(--gap) + 1px);position:absolute;left:0}.toast:before{content:"";z-index:-1;width:100%;height:100%;position:absolute;top:0;left:0}.toast-container{padding-inline:calc(var(--spacing)*4);min-width:20rem;max-width:min(100%,25rem);z-index:var(--t-z-toast);display:flex;position:fixed;top:7rem;bottom:auto;left:50%;transform:translate(-50%)}.toast-close{--tw-border-style:none;color:var(--color-slate-400);fill:#fff;opacity:0;border-style:none;justify-content:center;align-items:center;width:1.25rem;height:1.25rem;transition:opacity .5s;display:flex;position:absolute;top:0;right:0;transform:translate(40%,-50%)}.toast:hover .toast-close{opacity:1}.toast-icon{width:22px;height:22px}.tooltip-positioner{z-index:var(--t-z-tooltip)}.tooltip-popup{box-sizing:border-box;color:#fff;background-color:var(--t-neutral-900);transform-origin:var(--transform-origin);white-space:nowrap;z-index:var(--t-z-tooltip);border-radius:.25rem;flex-direction:column;padding:.125rem .5rem;font-size:.75rem;font-weight:400;line-height:1.25rem;transition:transform .15s,opacity .15s;display:flex}.tooltip-popup[data-starting-style],.tooltip-popup[data-ending-style]{opacity:0;transform:scale(.9)}.tooltip-popup[data-instant]{transition-duration:0s}@media (prefers-color-scheme:light){.tooltip-popup{outline:1px solid var(--color-neutral-800)}}@media (prefers-color-scheme:dark){.tooltip-popup{outline:1px solid var(--color-neutral-800);outline-offset:-1px}}.tooltip-arrow{z-index:var(--t-z-tooltip);display:flex}.tooltip-arrow[data-side=top]{bottom:-12px;rotate:180deg}.tooltip-arrow[data-side=bottom]{top:-12px;rotate:none}.tooltip-arrow[data-side=left]{right:-13px;rotate:90deg}.tooltip-arrow[data-side=right]{left:-13px;rotate:-90deg}.h1{--tw-font-weight:var(--font-weight-semibold);font-size:2rem;line-height:1.5;font-weight:var(--font-weight-semibold)}@media (min-width:64rem){.h1{font-size:2.5rem}}.h2{--tw-font-weight:var(--font-weight-medium);font-size:1.75rem;line-height:1.5;font-weight:var(--font-weight-medium)}@media (min-width:64rem){.h2{font-size:2rem}}.h3{--tw-font-weight:var(--font-weight-medium);font-size:1.25rem;line-height:1.5;font-weight:var(--font-weight-medium)}.h4{--tw-font-weight:var(--font-weight-medium);font-size:1.125rem;line-height:1.75rem;font-weight:var(--font-weight-medium)}.h5{--tw-font-weight:var(--font-weight-medium);font-size:1rem;line-height:1.625rem;font-weight:var(--font-weight-medium)}.h6{--tw-font-weight:var(--font-weight-medium);font-size:.9375rem;line-height:1.5rem;font-weight:var(--font-weight-medium)}}@layer utilities{.z-dropdown{z-index:var(--t-z-dropdown)}.z-sticky{z-index:var(--t-z-sticky)}.z-fixed{z-index:var(--t-z-fixed)}.z-toolbar{z-index:var(--t-z-toolbar)}.z-offcanvas-backdrop{z-index:var(--t-z-offcanvas-backdrop)}.z-offcanvas{z-index:var(--t-z-offcanvas)}.z-sidebar{z-index:var(--t-z-sidebar)}.z-modal-backdrop{z-index:var(--t-z-modal-backdrop)}.z-modal{z-index:var(--t-z-modal)}.z-popover{z-index:var(--t-z-popover)}.z-tooltip{z-index:var(--t-z-tooltip)}.z-toast{z-index:var(--t-z-toast)}.absolute{position:absolute}.fixed{position:fixed}.relative{position:relative}.static{position:static}.sticky{position:sticky}.col-span-1{grid-column:span 1/span 1}.col-span-2{grid-column:span 2/span 2}.col-span-3{grid-column:span 3/span 3}.col-span-4{grid-column:span 4/span 4}.col-span-5{grid-column:span 5/span 5}.col-span-6{grid-column:span 6/span 6}.col-span-7{grid-column:span 7/span 7}.col-span-8{grid-column:span 8/span 8}.col-span-9{grid-column:span 9/span 9}.col-span-10{grid-column:span 10/span 10}.col-span-11{grid-column:span 11/span 11}.col-span-12{grid-column:span 12/span 12}.container{width:100%}@media (min-width:40rem){.container{max-width:40rem}}@media (min-width:48rem){.container{max-width:48rem}}@media (min-width:64rem){.container{max-width:64rem}}@media (min-width:80rem){.container{max-width:80rem}}@media (min-width:90rem){.container{max-width:90rem}}@media (min-width:100rem){.container{max-width:100rem}}.m-1{margin:calc(var(--spacing)*1)}.m-2{margin:calc(var(--spacing)*2)}.m-2xl{margin:var(--spacing-2xl)}.m-2xs{margin:var(--spacing-2xs)}.m-3{margin:calc(var(--spacing)*3)}.m-3xl{margin:var(--spacing-3xl)}.m-3xs{margin:var(--spacing-3xs)}.m-4{margin:calc(var(--spacing)*4)}.m-auto{margin:auto}.m-lg{margin:var(--spacing-lg)}.m-md{margin:var(--spacing-md)}.m-sm{margin:var(--spacing-sm)}.m-xl{margin:var(--spacing-xl)}.m-xs{margin:var(--spacing-xs)}.container{margin-inline:auto;padding-inline:2rem}.mx-1{margin-inline:calc(var(--spacing)*1)}.mx-2{margin-inline:calc(var(--spacing)*2)}.mx-2xl{margin-inline:var(--spacing-2xl)}.mx-2xs{margin-inline:var(--spacing-2xs)}.mx-3{margin-inline:calc(var(--spacing)*3)}.mx-3xl{margin-inline:var(--spacing-3xl)}.mx-3xs{margin-inline:var(--spacing-3xs)}.mx-4{margin-inline:calc(var(--spacing)*4)}.mx-auto{margin-inline:auto}.mx-lg{margin-inline:var(--spacing-lg)}.mx-md{margin-inline:var(--spacing-md)}.mx-sm{margin-inline:var(--spacing-sm)}.mx-xl{margin-inline:var(--spacing-xl)}.mx-xs{margin-inline:var(--spacing-xs)}.my-1{margin-block:calc(var(--spacing)*1)}.my-2{margin-block:calc(var(--spacing)*2)}.my-2xl{margin-block:var(--spacing-2xl)}.my-2xs{margin-block:var(--spacing-2xs)}.my-3{margin-block:calc(var(--spacing)*3)}.my-3xl{margin-block:var(--spacing-3xl)}.my-3xs{margin-block:var(--spacing-3xs)}.my-4{margin-block:calc(var(--spacing)*4)}.my-auto{margin-block:auto}.my-lg{margin-block:var(--spacing-lg)}.my-md{margin-block:var(--spacing-md)}.my-sm{margin-block:var(--spacing-sm)}.my-xl{margin-block:var(--spacing-xl)}.my-xs{margin-block:var(--spacing-xs)}.ms-1{margin-inline-start:calc(var(--spacing)*1)}.ms-2{margin-inline-start:calc(var(--spacing)*2)}.ms-2xl{margin-inline-start:var(--spacing-2xl)}.ms-2xs{margin-inline-start:var(--spacing-2xs)}.ms-3{margin-inline-start:calc(var(--spacing)*3)}.ms-3xl{margin-inline-start:var(--spacing-3xl)}.ms-3xs{margin-inline-start:var(--spacing-3xs)}.ms-4{margin-inline-start:calc(var(--spacing)*4)}.ms-auto{margin-inline-start:auto}.ms-lg{margin-inline-start:var(--spacing-lg)}.ms-md{margin-inline-start:var(--spacing-md)}.ms-sm{margin-inline-start:var(--spacing-sm)}.ms-xl{margin-inline-start:var(--spacing-xl)}.ms-xs{margin-inline-start:var(--spacing-xs)}.me-1{margin-inline-end:calc(var(--spacing)*1)}.me-2{margin-inline-end:calc(var(--spacing)*2)}.me-2xl{margin-inline-end:var(--spacing-2xl)}.me-2xs{margin-inline-end:var(--spacing-2xs)}.me-3{margin-inline-end:calc(var(--spacing)*3)}.me-3xl{margin-inline-end:var(--spacing-3xl)}.me-3xs{margin-inline-end:var(--spacing-3xs)}.me-4{margin-inline-end:calc(var(--spacing)*4)}.me-auto{margin-inline-end:auto}.me-lg{margin-inline-end:var(--spacing-lg)}.me-md{margin-inline-end:var(--spacing-md)}.me-sm{margin-inline-end:var(--spacing-sm)}.me-xl{margin-inline-end:var(--spacing-xl)}.me-xs{margin-inline-end:var(--spacing-xs)}.mt-1{margin-top:calc(var(--spacing)*1)}.mt-2{margin-top:calc(var(--spacing)*2)}.mt-2xl{margin-top:var(--spacing-2xl)}.mt-2xs{margin-top:var(--spacing-2xs)}.mt-3{margin-top:calc(var(--spacing)*3)}.mt-3xl{margin-top:var(--spacing-3xl)}.mt-3xs{margin-top:var(--spacing-3xs)}.mt-4{margin-top:calc(var(--spacing)*4)}.mt-auto{margin-top:auto}.mt-lg{margin-top:var(--spacing-lg)}.mt-md{margin-top:var(--spacing-md)}.mt-sm{margin-top:var(--spacing-sm)}.mt-xl{margin-top:var(--spacing-xl)}.mt-xs{margin-top:var(--spacing-xs)}.mb-1{margin-bottom:calc(var(--spacing)*1)}.mb-2{margin-bottom:calc(var(--spacing)*2)}.mb-2xl{margin-bottom:var(--spacing-2xl)}.mb-2xs{margin-bottom:var(--spacing-2xs)}.mb-3{margin-bottom:calc(var(--spacing)*3)}.mb-3xl{margin-bottom:var(--spacing-3xl)}.mb-3xs{margin-bottom:var(--spacing-3xs)}.mb-4{margin-bottom:calc(var(--spacing)*4)}.mb-auto{margin-bottom:auto}.mb-lg{margin-bottom:var(--spacing-lg)}.mb-md{margin-bottom:var(--spacing-md)}.mb-sm{margin-bottom:var(--spacing-sm)}.mb-xl{margin-bottom:var(--spacing-xl)}.mb-xs{margin-bottom:var(--spacing-xs)}.block{display:block}.flex{display:flex}.grid{display:grid}.hidden{display:none}.hidden\!{display:none!important}.inline{display:inline}.inline-block{display:inline-block}.inline-flex{display:inline-flex}.aspect-auto{aspect-ratio:auto}.aspect-square{aspect-ratio:1}.aspect-video{aspect-ratio:var(--aspect-video)}.h-auto{height:auto}.h-dvh{height:100dvh}.h-full{height:100%}.h-screen{height:100vh}.container-5xl{width:var(--container-5xl)}.w-auto{width:auto}.w-dvh{width:100dvh}.w-full{width:100%}.w-screen{width:100vw}.flex-auto{flex:auto}.flex-initial{flex:0 auto}.flex-none{flex:none}.shrink{flex-shrink:1}.shrink-0{flex-shrink:0}.grow{flex-grow:1}.grow-0{flex-grow:0}.transform{transform:var(--tw-rotate-x,)var(--tw-rotate-y,)var(--tw-rotate-z,)var(--tw-skew-x,)var(--tw-skew-y,)}.cursor-pointer{cursor:pointer}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}.grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}.grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}.grid-cols-6{grid-template-columns:repeat(6,minmax(0,1fr))}.grid-cols-7{grid-template-columns:repeat(7,minmax(0,1fr))}.grid-cols-8{grid-template-columns:repeat(8,minmax(0,1fr))}.grid-cols-9{grid-template-columns:repeat(9,minmax(0,1fr))}.grid-cols-10{grid-template-columns:repeat(10,minmax(0,1fr))}.grid-cols-11{grid-template-columns:repeat(11,minmax(0,1fr))}.grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr))}.flex-col{flex-direction:column}.flex-col-reverse{flex-direction:column-reverse}.flex-row{flex-direction:row}.flex-row-reverse{flex-direction:row-reverse}.flex-nowrap{flex-wrap:nowrap}.flex-wrap{flex-wrap:wrap}.items-baseline{align-items:baseline}.items-center{align-items:center}.items-end{align-items:flex-end}.items-start{align-items:flex-start}.items-stretch{align-items:stretch}.justify-around{justify-content:space-around}.justify-between{justify-content:space-between}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}.justify-evenly{justify-content:space-evenly}.justify-normal{justify-content:normal}.justify-start{justify-content:flex-start}.justify-stretch{justify-content:stretch}.btn-2xl{--t-btn-padding-x:1rem;--t-btn-padding-y:.625rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.625rem}.btn-2xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.btn-3xl{--t-btn-padding-x:1.25rem;--t-btn-padding-y:.875rem;border-radius:.5rem;gap:.5rem;font-size:1rem;line-height:1.625rem}.btn-3xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.btn-xl{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.375rem}.btn-xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.btn-lg{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;line-height:1.125rem}.btn-lg.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.gap-1{gap:calc(var(--spacing)*1)}.gap-2{gap:calc(var(--spacing)*2)}.gap-2xl{gap:var(--spacing-2xl)}.gap-2xs{gap:var(--spacing-2xs)}.gap-3{gap:calc(var(--spacing)*3)}.gap-3xl{gap:var(--spacing-3xl)}.gap-3xs{gap:var(--spacing-3xs)}.gap-4{gap:calc(var(--spacing)*4)}.gap-lg{gap:var(--spacing-lg)}.gap-md{gap:var(--spacing-md)}.gap-sm{gap:var(--spacing-sm)}.gap-xl{gap:var(--spacing-xl)}.gap-xs{gap:var(--spacing-xs)}.self-auto{align-self:auto}.self-baseline{align-self:baseline}.self-center{align-self:center}.self-end{align-self:flex-end}.self-start{align-self:flex-start}.self-stretch{align-self:stretch}.truncate{text-overflow:ellipsis;white-space:nowrap;overflow:hidden}.overflow-auto{overflow:auto}.overflow-clip{overflow:clip}.overflow-hidden{overflow:hidden}.overflow-scroll{overflow:scroll}.overflow-visible{overflow:visible}.rounded-2xl{border-radius:var(--radius-2xl)}.rounded-3xl{border-radius:var(--radius-3xl)}.rounded-4xl{border-radius:var(--radius-4xl)}.rounded-full{border-radius:3.40282e38px}.rounded-lg{border-radius:var(--radius-lg)}.rounded-md{border-radius:var(--radius-md)}.rounded-sm{border-radius:var(--radius-sm)}.rounded-xl{border-radius:var(--radius-xl)}.rounded-xs{border-radius:var(--radius-xs)}.toast-danger{background-color:var(--color-danger-100);color:var(--color-danger-500)}.toast-danger .toast-close{color:#f93827b3}@supports (color:color-mix(in lab,red,red)){.toast-danger .toast-close{color:color-mix(in oklab,var(--color-danger-500)70%,transparent)}}@media (hover:hover){.toast-danger .toast-close:hover{fill:var(--color-danger-100);color:var(--color-danger-500)}}.toast-danger .toast-icon{fill:var(--color-danger-500);color:#fff}.toast-success{background-color:var(--color-success-100);color:var(--color-success-500)}.toast-success .toast-close{color:#00a63eb3}@supports (color:color-mix(in lab,red,red)){.toast-success .toast-close{color:color-mix(in oklab,var(--color-success-500)70%,transparent)}}@media (hover:hover){.toast-success .toast-close:hover{fill:var(--color-success-100);color:var(--color-success-500)}}.toast-success .toast-icon{fill:var(--color-success-500);color:#fff}.toast-warning{background-color:var(--color-warning-100);color:var(--color-warning-500)}.toast-warning .toast-close{color:#fe9a00b3}@supports (color:color-mix(in lab,red,red)){.toast-warning .toast-close{color:color-mix(in oklab,var(--color-warning-500)70%,transparent)}}@media (hover:hover){.toast-warning .toast-close:hover{fill:var(--color-warning-100);color:var(--color-warning-500)}}.toast-warning .toast-icon{fill:var(--color-warning-500);color:#fff}.bg-danger{background-color:var(--color-danger)}.bg-interaction\/10{background-color:#1e5ae11a}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/10{background-color:color-mix(in oklab,var(--color-interaction)10%,transparent)}}.bg-interaction\/20{background-color:#1e5ae133}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/20{background-color:color-mix(in oklab,var(--color-interaction)20%,transparent)}}.bg-interaction\/30{background-color:#1e5ae14d}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/30{background-color:color-mix(in oklab,var(--color-interaction)30%,transparent)}}.bg-interaction\/40{background-color:#1e5ae166}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/40{background-color:color-mix(in oklab,var(--color-interaction)40%,transparent)}}.bg-interaction\/50{background-color:#1e5ae180}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/50{background-color:color-mix(in oklab,var(--color-interaction)50%,transparent)}}.bg-interaction\/60{background-color:#1e5ae199}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/60{background-color:color-mix(in oklab,var(--color-interaction)60%,transparent)}}.bg-interaction\/70{background-color:#1e5ae1b3}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/70{background-color:color-mix(in oklab,var(--color-interaction)70%,transparent)}}.bg-interaction\/80{background-color:#1e5ae1cc}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/80{background-color:color-mix(in oklab,var(--color-interaction)80%,transparent)}}.bg-interaction\/90{background-color:#1e5ae1e6}@supports (color:color-mix(in lab,red,red)){.bg-interaction\/90{background-color:color-mix(in oklab,var(--color-interaction)90%,transparent)}}.bg-neutral-50{background-color:var(--color-neutral-50)}.bg-neutral-100{background-color:var(--color-neutral-100)}.bg-neutral-200{background-color:var(--color-neutral-200)}.bg-neutral-300{background-color:var(--color-neutral-300)}.bg-neutral-400{background-color:var(--color-neutral-400)}.bg-neutral-500{background-color:var(--color-neutral-500)}.bg-neutral-600{background-color:var(--color-neutral-600)}.bg-neutral-700{background-color:var(--color-neutral-700)}.bg-neutral-800{background-color:var(--color-neutral-800)}.bg-neutral-900{background-color:var(--color-neutral-900)}.bg-primary{background-color:var(--color-primary)}.bg-primary-50{background-color:var(--color-primary-50)}.bg-primary-300{background-color:var(--color-primary-300)}.bg-primary-500{background-color:var(--color-primary-500)}.bg-white{background-color:var(--color-white)}.fill-neutral-900{fill:var(--color-neutral-900)}.p-1{padding:calc(var(--spacing)*1)}.p-2{padding:calc(var(--spacing)*2)}.p-2xl{padding:var(--spacing-2xl)}.p-2xs{padding:var(--spacing-2xs)}.p-3{padding:calc(var(--spacing)*3)}.p-3xl{padding:var(--spacing-3xl)}.p-3xs{padding:var(--spacing-3xs)}.p-4{padding:calc(var(--spacing)*4)}.p-lg{padding:var(--spacing-lg)}.p-md{padding:var(--spacing-md)}.p-sm{padding:var(--spacing-sm)}.p-xl{padding:var(--spacing-xl)}.p-xs{padding:var(--spacing-xs)}.px-1{padding-inline:calc(var(--spacing)*1)}.px-2{padding-inline:calc(var(--spacing)*2)}.px-2xl{padding-inline:var(--spacing-2xl)}.px-2xs{padding-inline:var(--spacing-2xs)}.px-3{padding-inline:calc(var(--spacing)*3)}.px-3xl{padding-inline:var(--spacing-3xl)}.px-3xs{padding-inline:var(--spacing-3xs)}.px-4{padding-inline:calc(var(--spacing)*4)}.px-lg{padding-inline:var(--spacing-lg)}.px-md{padding-inline:var(--spacing-md)}.px-sm{padding-inline:var(--spacing-sm)}.px-xl{padding-inline:var(--spacing-xl)}.px-xs{padding-inline:var(--spacing-xs)}.py-1{padding-block:calc(var(--spacing)*1)}.py-2{padding-block:calc(var(--spacing)*2)}.py-2xl{padding-block:var(--spacing-2xl)}.py-2xs{padding-block:var(--spacing-2xs)}.py-3{padding-block:calc(var(--spacing)*3)}.py-3xl{padding-block:var(--spacing-3xl)}.py-3xs{padding-block:var(--spacing-3xs)}.py-4{padding-block:calc(var(--spacing)*4)}.py-lg{padding-block:var(--spacing-lg)}.py-md{padding-block:var(--spacing-md)}.py-sm{padding-block:var(--spacing-sm)}.py-xl{padding-block:var(--spacing-xl)}.py-xs{padding-block:var(--spacing-xs)}.ps-1{padding-inline-start:calc(var(--spacing)*1)}.ps-2{padding-inline-start:calc(var(--spacing)*2)}.ps-2xl{padding-inline-start:var(--spacing-2xl)}.ps-2xs{padding-inline-start:var(--spacing-2xs)}.ps-3{padding-inline-start:calc(var(--spacing)*3)}.ps-3xl{padding-inline-start:var(--spacing-3xl)}.ps-3xs{padding-inline-start:var(--spacing-3xs)}.ps-4{padding-inline-start:calc(var(--spacing)*4)}.ps-lg{padding-inline-start:var(--spacing-lg)}.ps-md{padding-inline-start:var(--spacing-md)}.ps-sm{padding-inline-start:var(--spacing-sm)}.ps-xl{padding-inline-start:var(--spacing-xl)}.ps-xs{padding-inline-start:var(--spacing-xs)}.pe-1{padding-inline-end:calc(var(--spacing)*1)}.pe-2{padding-inline-end:calc(var(--spacing)*2)}.pe-2xl{padding-inline-end:var(--spacing-2xl)}.pe-2xs{padding-inline-end:var(--spacing-2xs)}.pe-3{padding-inline-end:calc(var(--spacing)*3)}.pe-3xl{padding-inline-end:var(--spacing-3xl)}.pe-3xs{padding-inline-end:var(--spacing-3xs)}.pe-4{padding-inline-end:calc(var(--spacing)*4)}.pe-lg{padding-inline-end:var(--spacing-lg)}.pe-md{padding-inline-end:var(--spacing-md)}.pe-sm{padding-inline-end:var(--spacing-sm)}.pe-xl{padding-inline-end:var(--spacing-xl)}.pe-xs{padding-inline-end:var(--spacing-xs)}.pt-1{padding-top:calc(var(--spacing)*1)}.pt-2{padding-top:calc(var(--spacing)*2)}.pt-2xl{padding-top:var(--spacing-2xl)}.pt-2xs{padding-top:var(--spacing-2xs)}.pt-3{padding-top:calc(var(--spacing)*3)}.pt-3xl{padding-top:var(--spacing-3xl)}.pt-3xs{padding-top:var(--spacing-3xs)}.pt-4{padding-top:calc(var(--spacing)*4)}.pt-lg{padding-top:var(--spacing-lg)}.pt-md{padding-top:var(--spacing-md)}.pt-sm{padding-top:var(--spacing-sm)}.pt-xl{padding-top:var(--spacing-xl)}.pt-xs{padding-top:var(--spacing-xs)}.pb-1{padding-bottom:calc(var(--spacing)*1)}.pb-2{padding-bottom:calc(var(--spacing)*2)}.pb-2xl{padding-bottom:var(--spacing-2xl)}.pb-2xs{padding-bottom:var(--spacing-2xs)}.pb-3{padding-bottom:calc(var(--spacing)*3)}.pb-3xl{padding-bottom:var(--spacing-3xl)}.pb-3xs{padding-bottom:var(--spacing-3xs)}.pb-4{padding-bottom:calc(var(--spacing)*4)}.pb-lg{padding-bottom:var(--spacing-lg)}.pb-md{padding-bottom:var(--spacing-md)}.pb-sm{padding-bottom:var(--spacing-sm)}.pb-xl{padding-bottom:var(--spacing-xl)}.pb-xs{padding-bottom:var(--spacing-xs)}.text-center{text-align:center}.text-end{text-align:end}.text-justify{text-align:justify}.text-start{text-align:start}.btn-xs{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;font-size:.75rem;line-height:.875rem}.btn-xs.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.text-2xl{font-size:var(--text-2xl);line-height:var(--tw-leading,var(--text-2xl--line-height))}.text-3xl{font-size:var(--text-3xl);line-height:var(--tw-leading,var(--text-3xl--line-height))}.text-4xl{font-size:var(--text-4xl);line-height:var(--tw-leading,var(--text-4xl--line-height))}.text-base{font-size:var(--text-base);line-height:var(--tw-leading,var(--text-base--line-height))}.text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.text-xl{font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height))}.text-xs{font-size:var(--text-xs);line-height:var(--tw-leading,var(--text-xs--line-height))}.text-2xs{font-size:var(--text-2xs)}.btn-sm{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;line-height:1.125rem}.btn-sm.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.leading-2xl{--tw-leading:var(--spacing-2xl);line-height:var(--spacing-2xl)}.leading-3xl{--tw-leading:var(--spacing-3xl);line-height:var(--spacing-3xl)}.leading-lg{--tw-leading:var(--spacing-lg);line-height:var(--spacing-lg)}.leading-sm{--tw-leading:var(--spacing-sm);line-height:var(--spacing-sm)}.leading-xl{--tw-leading:var(--spacing-xl);line-height:var(--spacing-xl)}.leading-xs{--tw-leading:var(--spacing-xs);line-height:var(--spacing-xs)}.font-black{--tw-font-weight:var(--font-weight-black);font-weight:var(--font-weight-black)}.font-bold{--tw-font-weight:var(--font-weight-bold);font-weight:var(--font-weight-bold)}.font-extrabold{--tw-font-weight:var(--font-weight-extrabold);font-weight:var(--font-weight-extrabold)}.font-medium{--tw-font-weight:var(--font-weight-medium);font-weight:var(--font-weight-medium)}.font-normal{--tw-font-weight:var(--font-weight-normal);font-weight:var(--font-weight-normal)}.font-semibold{--tw-font-weight:var(--font-weight-semibold);font-weight:var(--font-weight-semibold)}.text-clip{text-overflow:clip}.text-ellipsis{text-overflow:ellipsis}.text-danger{color:var(--color-danger)}.text-neutral-100{color:var(--color-neutral-100)}.text-neutral-200{color:var(--color-neutral-200)}.text-neutral-300{color:var(--color-neutral-300)}.text-neutral-400{color:var(--color-neutral-400)}.text-neutral-500{color:var(--color-neutral-500)}.text-neutral-600{color:var(--color-neutral-600)}.text-neutral-700{color:var(--color-neutral-700)}.text-neutral-800{color:var(--color-neutral-800)}.text-neutral-900{color:var(--color-neutral-900)}.text-primary{color:var(--color-primary)}.text-white{color:var(--color-white)}.italic{font-style:italic}.underline{text-decoration-line:underline}.shadow{--tw-shadow:0 1px 3px 0 var(--tw-shadow-color,#0000001a),0 1px 2px -1px var(--tw-shadow-color,#0000001a);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.outline-none{--tw-outline-style:none;outline-style:none}@media (hover:hover){.hover\:bg-danger:hover{background-color:var(--color-danger)}.hover\:bg-interaction\/10:hover{background-color:#1e5ae11a}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/10:hover{background-color:color-mix(in oklab,var(--color-interaction)10%,transparent)}}.hover\:bg-interaction\/20:hover{background-color:#1e5ae133}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/20:hover{background-color:color-mix(in oklab,var(--color-interaction)20%,transparent)}}.hover\:bg-interaction\/30:hover{background-color:#1e5ae14d}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/30:hover{background-color:color-mix(in oklab,var(--color-interaction)30%,transparent)}}.hover\:bg-interaction\/40:hover{background-color:#1e5ae166}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/40:hover{background-color:color-mix(in oklab,var(--color-interaction)40%,transparent)}}.hover\:bg-interaction\/50:hover{background-color:#1e5ae180}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/50:hover{background-color:color-mix(in oklab,var(--color-interaction)50%,transparent)}}.hover\:bg-interaction\/60:hover{background-color:#1e5ae199}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/60:hover{background-color:color-mix(in oklab,var(--color-interaction)60%,transparent)}}.hover\:bg-interaction\/70:hover{background-color:#1e5ae1b3}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/70:hover{background-color:color-mix(in oklab,var(--color-interaction)70%,transparent)}}.hover\:bg-interaction\/80:hover{background-color:#1e5ae1cc}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/80:hover{background-color:color-mix(in oklab,var(--color-interaction)80%,transparent)}}.hover\:bg-interaction\/90:hover{background-color:#1e5ae1e6}@supports (color:color-mix(in lab,red,red)){.hover\:bg-interaction\/90:hover{background-color:color-mix(in oklab,var(--color-interaction)90%,transparent)}}.hover\:bg-neutral-50:hover{background-color:var(--color-neutral-50)}.hover\:bg-neutral-100:hover{background-color:var(--color-neutral-100)}.hover\:bg-neutral-200:hover{background-color:var(--color-neutral-200)}.hover\:bg-neutral-300:hover{background-color:var(--color-neutral-300)}.hover\:bg-neutral-400:hover{background-color:var(--color-neutral-400)}.hover\:bg-neutral-500:hover{background-color:var(--color-neutral-500)}.hover\:bg-neutral-600:hover{background-color:var(--color-neutral-600)}.hover\:bg-neutral-700:hover{background-color:var(--color-neutral-700)}.hover\:bg-neutral-800:hover{background-color:var(--color-neutral-800)}.hover\:bg-neutral-900:hover{background-color:var(--color-neutral-900)}.hover\:bg-primary:hover{background-color:var(--color-primary)}.hover\:bg-primary-50:hover{background-color:var(--color-primary-50)}.hover\:bg-primary-300:hover{background-color:var(--color-primary-300)}.hover\:bg-primary-500:hover{background-color:var(--color-primary-500)}.hover\:bg-white:hover{background-color:var(--color-white)}.hover\:text-danger:hover{color:var(--color-danger)}.hover\:text-neutral-100:hover{color:var(--color-neutral-100)}.hover\:text-neutral-200:hover{color:var(--color-neutral-200)}.hover\:text-neutral-300:hover{color:var(--color-neutral-300)}.hover\:text-neutral-400:hover{color:var(--color-neutral-400)}.hover\:text-neutral-500:hover{color:var(--color-neutral-500)}.hover\:text-neutral-600:hover{color:var(--color-neutral-600)}.hover\:text-neutral-700:hover{color:var(--color-neutral-700)}.hover\:text-neutral-800:hover{color:var(--color-neutral-800)}.hover\:text-neutral-900:hover{color:var(--color-neutral-900)}.hover\:text-primary:hover{color:var(--color-primary)}.hover\:text-white:hover{color:var(--color-white)}.hover\:underline:hover{text-decoration-line:underline}}.focus\:bg-danger:focus{background-color:var(--color-danger)}.focus\:bg-interaction\/10:focus{background-color:#1e5ae11a}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/10:focus{background-color:color-mix(in oklab,var(--color-interaction)10%,transparent)}}.focus\:bg-interaction\/20:focus{background-color:#1e5ae133}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/20:focus{background-color:color-mix(in oklab,var(--color-interaction)20%,transparent)}}.focus\:bg-interaction\/30:focus{background-color:#1e5ae14d}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/30:focus{background-color:color-mix(in oklab,var(--color-interaction)30%,transparent)}}.focus\:bg-interaction\/40:focus{background-color:#1e5ae166}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/40:focus{background-color:color-mix(in oklab,var(--color-interaction)40%,transparent)}}.focus\:bg-interaction\/50:focus{background-color:#1e5ae180}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/50:focus{background-color:color-mix(in oklab,var(--color-interaction)50%,transparent)}}.focus\:bg-interaction\/60:focus{background-color:#1e5ae199}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/60:focus{background-color:color-mix(in oklab,var(--color-interaction)60%,transparent)}}.focus\:bg-interaction\/70:focus{background-color:#1e5ae1b3}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/70:focus{background-color:color-mix(in oklab,var(--color-interaction)70%,transparent)}}.focus\:bg-interaction\/80:focus{background-color:#1e5ae1cc}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/80:focus{background-color:color-mix(in oklab,var(--color-interaction)80%,transparent)}}.focus\:bg-interaction\/90:focus{background-color:#1e5ae1e6}@supports (color:color-mix(in lab,red,red)){.focus\:bg-interaction\/90:focus{background-color:color-mix(in oklab,var(--color-interaction)90%,transparent)}}.focus\:bg-neutral-50:focus{background-color:var(--color-neutral-50)}.focus\:bg-neutral-100:focus{background-color:var(--color-neutral-100)}.focus\:bg-neutral-200:focus{background-color:var(--color-neutral-200)}.focus\:bg-neutral-300:focus{background-color:var(--color-neutral-300)}.focus\:bg-neutral-400:focus{background-color:var(--color-neutral-400)}.focus\:bg-neutral-500:focus{background-color:var(--color-neutral-500)}.focus\:bg-neutral-600:focus{background-color:var(--color-neutral-600)}.focus\:bg-neutral-700:focus{background-color:var(--color-neutral-700)}.focus\:bg-neutral-800:focus{background-color:var(--color-neutral-800)}.focus\:bg-neutral-900:focus{background-color:var(--color-neutral-900)}.focus\:bg-primary:focus{background-color:var(--color-primary)}.focus\:bg-primary-50:focus{background-color:var(--color-primary-50)}.focus\:bg-primary-300:focus{background-color:var(--color-primary-300)}.focus\:bg-primary-500:focus{background-color:var(--color-primary-500)}.focus\:bg-white:focus{background-color:var(--color-white)}.focus\:text-danger:focus{color:var(--color-danger)}.focus\:text-neutral-100:focus{color:var(--color-neutral-100)}.focus\:text-neutral-200:focus{color:var(--color-neutral-200)}.focus\:text-neutral-300:focus{color:var(--color-neutral-300)}.focus\:text-neutral-400:focus{color:var(--color-neutral-400)}.focus\:text-neutral-500:focus{color:var(--color-neutral-500)}.focus\:text-neutral-600:focus{color:var(--color-neutral-600)}.focus\:text-neutral-700:focus{color:var(--color-neutral-700)}.focus\:text-neutral-800:focus{color:var(--color-neutral-800)}.focus\:text-neutral-900:focus{color:var(--color-neutral-900)}.focus\:text-primary:focus{color:var(--color-primary)}.focus\:text-white:focus{color:var(--color-white)}.focus\:underline:focus{text-decoration-line:underline}@media (min-width:40rem){.sm\:absolute{position:absolute}.sm\:fixed{position:fixed}.sm\:relative{position:relative}.sm\:static{position:static}.sm\:sticky{position:sticky}.sm\:col-span-1{grid-column:span 1/span 1}.sm\:col-span-2{grid-column:span 2/span 2}.sm\:col-span-3{grid-column:span 3/span 3}.sm\:col-span-4{grid-column:span 4/span 4}.sm\:col-span-5{grid-column:span 5/span 5}.sm\:col-span-6{grid-column:span 6/span 6}.sm\:col-span-7{grid-column:span 7/span 7}.sm\:col-span-8{grid-column:span 8/span 8}.sm\:col-span-9{grid-column:span 9/span 9}.sm\:col-span-10{grid-column:span 10/span 10}.sm\:col-span-11{grid-column:span 11/span 11}.sm\:col-span-12{grid-column:span 12/span 12}.sm\:m-1{margin:calc(var(--spacing)*1)}.sm\:m-2{margin:calc(var(--spacing)*2)}.sm\:m-2xl{margin:var(--spacing-2xl)}.sm\:m-2xs{margin:var(--spacing-2xs)}.sm\:m-3{margin:calc(var(--spacing)*3)}.sm\:m-3xl{margin:var(--spacing-3xl)}.sm\:m-3xs{margin:var(--spacing-3xs)}.sm\:m-4{margin:calc(var(--spacing)*4)}.sm\:m-auto{margin:auto}.sm\:m-lg{margin:var(--spacing-lg)}.sm\:m-md{margin:var(--spacing-md)}.sm\:m-sm{margin:var(--spacing-sm)}.sm\:m-xl{margin:var(--spacing-xl)}.sm\:m-xs{margin:var(--spacing-xs)}.sm\:mx-1{margin-inline:calc(var(--spacing)*1)}.sm\:mx-2{margin-inline:calc(var(--spacing)*2)}.sm\:mx-2xl{margin-inline:var(--spacing-2xl)}.sm\:mx-2xs{margin-inline:var(--spacing-2xs)}.sm\:mx-3{margin-inline:calc(var(--spacing)*3)}.sm\:mx-3xl{margin-inline:var(--spacing-3xl)}.sm\:mx-3xs{margin-inline:var(--spacing-3xs)}.sm\:mx-4{margin-inline:calc(var(--spacing)*4)}.sm\:mx-auto{margin-inline:auto}.sm\:mx-lg{margin-inline:var(--spacing-lg)}.sm\:mx-md{margin-inline:var(--spacing-md)}.sm\:mx-sm{margin-inline:var(--spacing-sm)}.sm\:mx-xl{margin-inline:var(--spacing-xl)}.sm\:mx-xs{margin-inline:var(--spacing-xs)}.sm\:my-1{margin-block:calc(var(--spacing)*1)}.sm\:my-2{margin-block:calc(var(--spacing)*2)}.sm\:my-2xl{margin-block:var(--spacing-2xl)}.sm\:my-2xs{margin-block:var(--spacing-2xs)}.sm\:my-3{margin-block:calc(var(--spacing)*3)}.sm\:my-3xl{margin-block:var(--spacing-3xl)}.sm\:my-3xs{margin-block:var(--spacing-3xs)}.sm\:my-4{margin-block:calc(var(--spacing)*4)}.sm\:my-auto{margin-block:auto}.sm\:my-lg{margin-block:var(--spacing-lg)}.sm\:my-md{margin-block:var(--spacing-md)}.sm\:my-sm{margin-block:var(--spacing-sm)}.sm\:my-xl{margin-block:var(--spacing-xl)}.sm\:my-xs{margin-block:var(--spacing-xs)}.sm\:ms-1{margin-inline-start:calc(var(--spacing)*1)}.sm\:ms-2{margin-inline-start:calc(var(--spacing)*2)}.sm\:ms-2xl{margin-inline-start:var(--spacing-2xl)}.sm\:ms-2xs{margin-inline-start:var(--spacing-2xs)}.sm\:ms-3{margin-inline-start:calc(var(--spacing)*3)}.sm\:ms-3xl{margin-inline-start:var(--spacing-3xl)}.sm\:ms-3xs{margin-inline-start:var(--spacing-3xs)}.sm\:ms-4{margin-inline-start:calc(var(--spacing)*4)}.sm\:ms-auto{margin-inline-start:auto}.sm\:ms-lg{margin-inline-start:var(--spacing-lg)}.sm\:ms-md{margin-inline-start:var(--spacing-md)}.sm\:ms-sm{margin-inline-start:var(--spacing-sm)}.sm\:ms-xl{margin-inline-start:var(--spacing-xl)}.sm\:ms-xs{margin-inline-start:var(--spacing-xs)}.sm\:me-1{margin-inline-end:calc(var(--spacing)*1)}.sm\:me-2{margin-inline-end:calc(var(--spacing)*2)}.sm\:me-2xl{margin-inline-end:var(--spacing-2xl)}.sm\:me-2xs{margin-inline-end:var(--spacing-2xs)}.sm\:me-3{margin-inline-end:calc(var(--spacing)*3)}.sm\:me-3xl{margin-inline-end:var(--spacing-3xl)}.sm\:me-3xs{margin-inline-end:var(--spacing-3xs)}.sm\:me-4{margin-inline-end:calc(var(--spacing)*4)}.sm\:me-auto{margin-inline-end:auto}.sm\:me-lg{margin-inline-end:var(--spacing-lg)}.sm\:me-md{margin-inline-end:var(--spacing-md)}.sm\:me-sm{margin-inline-end:var(--spacing-sm)}.sm\:me-xl{margin-inline-end:var(--spacing-xl)}.sm\:me-xs{margin-inline-end:var(--spacing-xs)}.sm\:mt-1{margin-top:calc(var(--spacing)*1)}.sm\:mt-2{margin-top:calc(var(--spacing)*2)}.sm\:mt-2xl{margin-top:var(--spacing-2xl)}.sm\:mt-2xs{margin-top:var(--spacing-2xs)}.sm\:mt-3{margin-top:calc(var(--spacing)*3)}.sm\:mt-3xl{margin-top:var(--spacing-3xl)}.sm\:mt-3xs{margin-top:var(--spacing-3xs)}.sm\:mt-4{margin-top:calc(var(--spacing)*4)}.sm\:mt-auto{margin-top:auto}.sm\:mt-lg{margin-top:var(--spacing-lg)}.sm\:mt-md{margin-top:var(--spacing-md)}.sm\:mt-sm{margin-top:var(--spacing-sm)}.sm\:mt-xl{margin-top:var(--spacing-xl)}.sm\:mt-xs{margin-top:var(--spacing-xs)}.sm\:mb-1{margin-bottom:calc(var(--spacing)*1)}.sm\:mb-2{margin-bottom:calc(var(--spacing)*2)}.sm\:mb-2xl{margin-bottom:var(--spacing-2xl)}.sm\:mb-2xs{margin-bottom:var(--spacing-2xs)}.sm\:mb-3{margin-bottom:calc(var(--spacing)*3)}.sm\:mb-3xl{margin-bottom:var(--spacing-3xl)}.sm\:mb-3xs{margin-bottom:var(--spacing-3xs)}.sm\:mb-4{margin-bottom:calc(var(--spacing)*4)}.sm\:mb-auto{margin-bottom:auto}.sm\:mb-lg{margin-bottom:var(--spacing-lg)}.sm\:mb-md{margin-bottom:var(--spacing-md)}.sm\:mb-sm{margin-bottom:var(--spacing-sm)}.sm\:mb-xl{margin-bottom:var(--spacing-xl)}.sm\:mb-xs{margin-bottom:var(--spacing-xs)}.sm\:block{display:block}.sm\:flex{display:flex}.sm\:grid{display:grid}.sm\:hidden{display:none}.sm\:hidden\!{display:none!important}.sm\:inline{display:inline}.sm\:inline-block{display:inline-block}.sm\:inline-flex{display:inline-flex}.sm\:h-auto{height:auto}.sm\:h-dvh{height:100dvh}.sm\:h-full{height:100%}.sm\:h-screen{height:100vh}.sm\:w-auto{width:auto}.sm\:w-dvh{width:100dvh}.sm\:w-full{width:100%}.sm\:w-screen{width:100vw}.sm\:flex-auto{flex:auto}.sm\:flex-initial{flex:0 auto}.sm\:flex-none{flex:none}.sm\:grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.sm\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.sm\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}.sm\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}.sm\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}.sm\:grid-cols-6{grid-template-columns:repeat(6,minmax(0,1fr))}.sm\:grid-cols-7{grid-template-columns:repeat(7,minmax(0,1fr))}.sm\:grid-cols-8{grid-template-columns:repeat(8,minmax(0,1fr))}.sm\:grid-cols-9{grid-template-columns:repeat(9,minmax(0,1fr))}.sm\:grid-cols-10{grid-template-columns:repeat(10,minmax(0,1fr))}.sm\:grid-cols-11{grid-template-columns:repeat(11,minmax(0,1fr))}.sm\:grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr))}.sm\:flex-col{flex-direction:column}.sm\:flex-col-reverse{flex-direction:column-reverse}.sm\:flex-row{flex-direction:row}.sm\:flex-row-reverse{flex-direction:row-reverse}.sm\:flex-nowrap{flex-wrap:nowrap}.sm\:flex-wrap{flex-wrap:wrap}.sm\:items-baseline{align-items:baseline}.sm\:items-center{align-items:center}.sm\:items-end{align-items:flex-end}.sm\:items-start{align-items:flex-start}.sm\:items-stretch{align-items:stretch}.sm\:justify-around{justify-content:space-around}.sm\:justify-between{justify-content:space-between}.sm\:justify-center{justify-content:center}.sm\:justify-end{justify-content:flex-end}.sm\:justify-evenly{justify-content:space-evenly}.sm\:justify-normal{justify-content:normal}.sm\:justify-start{justify-content:flex-start}.sm\:justify-stretch{justify-content:stretch}.sm\:btn-2xl{--t-btn-padding-x:1rem;--t-btn-padding-y:.625rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.625rem}.sm\:btn-2xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.sm\:btn-3xl{--t-btn-padding-x:1.25rem;--t-btn-padding-y:.875rem;border-radius:.5rem;gap:.5rem;font-size:1rem;line-height:1.625rem}.sm\:btn-3xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.sm\:btn-xl{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.375rem}.sm\:btn-xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.sm\:btn-lg{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;line-height:1.125rem}.sm\:btn-lg.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.sm\:gap-1{gap:calc(var(--spacing)*1)}.sm\:gap-2{gap:calc(var(--spacing)*2)}.sm\:gap-2xl{gap:var(--spacing-2xl)}.sm\:gap-2xs{gap:var(--spacing-2xs)}.sm\:gap-3{gap:calc(var(--spacing)*3)}.sm\:gap-3xl{gap:var(--spacing-3xl)}.sm\:gap-3xs{gap:var(--spacing-3xs)}.sm\:gap-4{gap:calc(var(--spacing)*4)}.sm\:gap-lg{gap:var(--spacing-lg)}.sm\:gap-md{gap:var(--spacing-md)}.sm\:gap-sm{gap:var(--spacing-sm)}.sm\:gap-xl{gap:var(--spacing-xl)}.sm\:gap-xs{gap:var(--spacing-xs)}.sm\:self-auto{align-self:auto}.sm\:self-baseline{align-self:baseline}.sm\:self-center{align-self:center}.sm\:self-end{align-self:flex-end}.sm\:self-start{align-self:flex-start}.sm\:self-stretch{align-self:stretch}.sm\:truncate{text-overflow:ellipsis;white-space:nowrap;overflow:hidden}.sm\:overflow-auto{overflow:auto}.sm\:overflow-clip{overflow:clip}.sm\:overflow-hidden{overflow:hidden}.sm\:overflow-scroll{overflow:scroll}.sm\:overflow-visible{overflow:visible}.sm\:rounded-2xl{border-radius:var(--radius-2xl)}.sm\:rounded-3xl{border-radius:var(--radius-3xl)}.sm\:rounded-4xl{border-radius:var(--radius-4xl)}.sm\:rounded-full{border-radius:3.40282e38px}.sm\:rounded-lg{border-radius:var(--radius-lg)}.sm\:rounded-md{border-radius:var(--radius-md)}.sm\:rounded-sm{border-radius:var(--radius-sm)}.sm\:rounded-xl{border-radius:var(--radius-xl)}.sm\:rounded-xs{border-radius:var(--radius-xs)}.sm\:p-1{padding:calc(var(--spacing)*1)}.sm\:p-2{padding:calc(var(--spacing)*2)}.sm\:p-2xl{padding:var(--spacing-2xl)}.sm\:p-2xs{padding:var(--spacing-2xs)}.sm\:p-3{padding:calc(var(--spacing)*3)}.sm\:p-3xl{padding:var(--spacing-3xl)}.sm\:p-3xs{padding:var(--spacing-3xs)}.sm\:p-4{padding:calc(var(--spacing)*4)}.sm\:p-lg{padding:var(--spacing-lg)}.sm\:p-md{padding:var(--spacing-md)}.sm\:p-sm{padding:var(--spacing-sm)}.sm\:p-xl{padding:var(--spacing-xl)}.sm\:p-xs{padding:var(--spacing-xs)}.sm\:px-1{padding-inline:calc(var(--spacing)*1)}.sm\:px-2{padding-inline:calc(var(--spacing)*2)}.sm\:px-2xl{padding-inline:var(--spacing-2xl)}.sm\:px-2xs{padding-inline:var(--spacing-2xs)}.sm\:px-3{padding-inline:calc(var(--spacing)*3)}.sm\:px-3xl{padding-inline:var(--spacing-3xl)}.sm\:px-3xs{padding-inline:var(--spacing-3xs)}.sm\:px-4{padding-inline:calc(var(--spacing)*4)}.sm\:px-lg{padding-inline:var(--spacing-lg)}.sm\:px-md{padding-inline:var(--spacing-md)}.sm\:px-sm{padding-inline:var(--spacing-sm)}.sm\:px-xl{padding-inline:var(--spacing-xl)}.sm\:px-xs{padding-inline:var(--spacing-xs)}.sm\:py-1{padding-block:calc(var(--spacing)*1)}.sm\:py-2{padding-block:calc(var(--spacing)*2)}.sm\:py-2xl{padding-block:var(--spacing-2xl)}.sm\:py-2xs{padding-block:var(--spacing-2xs)}.sm\:py-3{padding-block:calc(var(--spacing)*3)}.sm\:py-3xl{padding-block:var(--spacing-3xl)}.sm\:py-3xs{padding-block:var(--spacing-3xs)}.sm\:py-4{padding-block:calc(var(--spacing)*4)}.sm\:py-lg{padding-block:var(--spacing-lg)}.sm\:py-md{padding-block:var(--spacing-md)}.sm\:py-sm{padding-block:var(--spacing-sm)}.sm\:py-xl{padding-block:var(--spacing-xl)}.sm\:py-xs{padding-block:var(--spacing-xs)}.sm\:ps-1{padding-inline-start:calc(var(--spacing)*1)}.sm\:ps-2{padding-inline-start:calc(var(--spacing)*2)}.sm\:ps-2xl{padding-inline-start:var(--spacing-2xl)}.sm\:ps-2xs{padding-inline-start:var(--spacing-2xs)}.sm\:ps-3{padding-inline-start:calc(var(--spacing)*3)}.sm\:ps-3xl{padding-inline-start:var(--spacing-3xl)}.sm\:ps-3xs{padding-inline-start:var(--spacing-3xs)}.sm\:ps-4{padding-inline-start:calc(var(--spacing)*4)}.sm\:ps-lg{padding-inline-start:var(--spacing-lg)}.sm\:ps-md{padding-inline-start:var(--spacing-md)}.sm\:ps-sm{padding-inline-start:var(--spacing-sm)}.sm\:ps-xl{padding-inline-start:var(--spacing-xl)}.sm\:ps-xs{padding-inline-start:var(--spacing-xs)}.sm\:pe-1{padding-inline-end:calc(var(--spacing)*1)}.sm\:pe-2{padding-inline-end:calc(var(--spacing)*2)}.sm\:pe-2xl{padding-inline-end:var(--spacing-2xl)}.sm\:pe-2xs{padding-inline-end:var(--spacing-2xs)}.sm\:pe-3{padding-inline-end:calc(var(--spacing)*3)}.sm\:pe-3xl{padding-inline-end:var(--spacing-3xl)}.sm\:pe-3xs{padding-inline-end:var(--spacing-3xs)}.sm\:pe-4{padding-inline-end:calc(var(--spacing)*4)}.sm\:pe-lg{padding-inline-end:var(--spacing-lg)}.sm\:pe-md{padding-inline-end:var(--spacing-md)}.sm\:pe-sm{padding-inline-end:var(--spacing-sm)}.sm\:pe-xl{padding-inline-end:var(--spacing-xl)}.sm\:pe-xs{padding-inline-end:var(--spacing-xs)}.sm\:pt-1{padding-top:calc(var(--spacing)*1)}.sm\:pt-2{padding-top:calc(var(--spacing)*2)}.sm\:pt-2xl{padding-top:var(--spacing-2xl)}.sm\:pt-2xs{padding-top:var(--spacing-2xs)}.sm\:pt-3{padding-top:calc(var(--spacing)*3)}.sm\:pt-3xl{padding-top:var(--spacing-3xl)}.sm\:pt-3xs{padding-top:var(--spacing-3xs)}.sm\:pt-4{padding-top:calc(var(--spacing)*4)}.sm\:pt-lg{padding-top:var(--spacing-lg)}.sm\:pt-md{padding-top:var(--spacing-md)}.sm\:pt-sm{padding-top:var(--spacing-sm)}.sm\:pt-xl{padding-top:var(--spacing-xl)}.sm\:pt-xs{padding-top:var(--spacing-xs)}.sm\:pb-1{padding-bottom:calc(var(--spacing)*1)}.sm\:pb-2{padding-bottom:calc(var(--spacing)*2)}.sm\:pb-2xl{padding-bottom:var(--spacing-2xl)}.sm\:pb-2xs{padding-bottom:var(--spacing-2xs)}.sm\:pb-3{padding-bottom:calc(var(--spacing)*3)}.sm\:pb-3xl{padding-bottom:var(--spacing-3xl)}.sm\:pb-3xs{padding-bottom:var(--spacing-3xs)}.sm\:pb-4{padding-bottom:calc(var(--spacing)*4)}.sm\:pb-lg{padding-bottom:var(--spacing-lg)}.sm\:pb-md{padding-bottom:var(--spacing-md)}.sm\:pb-sm{padding-bottom:var(--spacing-sm)}.sm\:pb-xl{padding-bottom:var(--spacing-xl)}.sm\:pb-xs{padding-bottom:var(--spacing-xs)}.sm\:text-center{text-align:center}.sm\:text-end{text-align:end}.sm\:text-justify{text-align:justify}.sm\:text-start{text-align:start}.sm\:btn-xs{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;font-size:.75rem;line-height:.875rem}.sm\:btn-xs.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.sm\:text-2xl{font-size:var(--text-2xl);line-height:var(--tw-leading,var(--text-2xl--line-height))}.sm\:text-3xl{font-size:var(--text-3xl);line-height:var(--tw-leading,var(--text-3xl--line-height))}.sm\:text-4xl{font-size:var(--text-4xl);line-height:var(--tw-leading,var(--text-4xl--line-height))}.sm\:text-base{font-size:var(--text-base);line-height:var(--tw-leading,var(--text-base--line-height))}.sm\:text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.sm\:text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.sm\:text-xl{font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height))}.sm\:text-xs{font-size:var(--text-xs);line-height:var(--tw-leading,var(--text-xs--line-height))}.sm\:text-2xs{font-size:var(--text-2xs)}.sm\:btn-sm{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;line-height:1.125rem}.sm\:btn-sm.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.sm\:leading-2xl{--tw-leading:var(--spacing-2xl);line-height:var(--spacing-2xl)}.sm\:leading-3xl{--tw-leading:var(--spacing-3xl);line-height:var(--spacing-3xl)}.sm\:leading-lg{--tw-leading:var(--spacing-lg);line-height:var(--spacing-lg)}.sm\:leading-sm{--tw-leading:var(--spacing-sm);line-height:var(--spacing-sm)}.sm\:leading-xl{--tw-leading:var(--spacing-xl);line-height:var(--spacing-xl)}.sm\:leading-xs{--tw-leading:var(--spacing-xs);line-height:var(--spacing-xs)}.sm\:text-clip{text-overflow:clip}.sm\:text-ellipsis{text-overflow:ellipsis}.sm\:italic{font-style:italic}}@media (min-width:48rem){.md\:absolute{position:absolute}.md\:fixed{position:fixed}.md\:relative{position:relative}.md\:static{position:static}.md\:sticky{position:sticky}.md\:col-span-1{grid-column:span 1/span 1}.md\:col-span-2{grid-column:span 2/span 2}.md\:col-span-3{grid-column:span 3/span 3}.md\:col-span-4{grid-column:span 4/span 4}.md\:col-span-5{grid-column:span 5/span 5}.md\:col-span-6{grid-column:span 6/span 6}.md\:col-span-7{grid-column:span 7/span 7}.md\:col-span-8{grid-column:span 8/span 8}.md\:col-span-9{grid-column:span 9/span 9}.md\:col-span-10{grid-column:span 10/span 10}.md\:col-span-11{grid-column:span 11/span 11}.md\:col-span-12{grid-column:span 12/span 12}.md\:m-1{margin:calc(var(--spacing)*1)}.md\:m-2{margin:calc(var(--spacing)*2)}.md\:m-2xl{margin:var(--spacing-2xl)}.md\:m-2xs{margin:var(--spacing-2xs)}.md\:m-3{margin:calc(var(--spacing)*3)}.md\:m-3xl{margin:var(--spacing-3xl)}.md\:m-3xs{margin:var(--spacing-3xs)}.md\:m-4{margin:calc(var(--spacing)*4)}.md\:m-auto{margin:auto}.md\:m-lg{margin:var(--spacing-lg)}.md\:m-md{margin:var(--spacing-md)}.md\:m-sm{margin:var(--spacing-sm)}.md\:m-xl{margin:var(--spacing-xl)}.md\:m-xs{margin:var(--spacing-xs)}.md\:mx-1{margin-inline:calc(var(--spacing)*1)}.md\:mx-2{margin-inline:calc(var(--spacing)*2)}.md\:mx-2xl{margin-inline:var(--spacing-2xl)}.md\:mx-2xs{margin-inline:var(--spacing-2xs)}.md\:mx-3{margin-inline:calc(var(--spacing)*3)}.md\:mx-3xl{margin-inline:var(--spacing-3xl)}.md\:mx-3xs{margin-inline:var(--spacing-3xs)}.md\:mx-4{margin-inline:calc(var(--spacing)*4)}.md\:mx-auto{margin-inline:auto}.md\:mx-lg{margin-inline:var(--spacing-lg)}.md\:mx-md{margin-inline:var(--spacing-md)}.md\:mx-sm{margin-inline:var(--spacing-sm)}.md\:mx-xl{margin-inline:var(--spacing-xl)}.md\:mx-xs{margin-inline:var(--spacing-xs)}.md\:my-1{margin-block:calc(var(--spacing)*1)}.md\:my-2{margin-block:calc(var(--spacing)*2)}.md\:my-2xl{margin-block:var(--spacing-2xl)}.md\:my-2xs{margin-block:var(--spacing-2xs)}.md\:my-3{margin-block:calc(var(--spacing)*3)}.md\:my-3xl{margin-block:var(--spacing-3xl)}.md\:my-3xs{margin-block:var(--spacing-3xs)}.md\:my-4{margin-block:calc(var(--spacing)*4)}.md\:my-auto{margin-block:auto}.md\:my-lg{margin-block:var(--spacing-lg)}.md\:my-md{margin-block:var(--spacing-md)}.md\:my-sm{margin-block:var(--spacing-sm)}.md\:my-xl{margin-block:var(--spacing-xl)}.md\:my-xs{margin-block:var(--spacing-xs)}.md\:ms-1{margin-inline-start:calc(var(--spacing)*1)}.md\:ms-2{margin-inline-start:calc(var(--spacing)*2)}.md\:ms-2xl{margin-inline-start:var(--spacing-2xl)}.md\:ms-2xs{margin-inline-start:var(--spacing-2xs)}.md\:ms-3{margin-inline-start:calc(var(--spacing)*3)}.md\:ms-3xl{margin-inline-start:var(--spacing-3xl)}.md\:ms-3xs{margin-inline-start:var(--spacing-3xs)}.md\:ms-4{margin-inline-start:calc(var(--spacing)*4)}.md\:ms-auto{margin-inline-start:auto}.md\:ms-lg{margin-inline-start:var(--spacing-lg)}.md\:ms-md{margin-inline-start:var(--spacing-md)}.md\:ms-sm{margin-inline-start:var(--spacing-sm)}.md\:ms-xl{margin-inline-start:var(--spacing-xl)}.md\:ms-xs{margin-inline-start:var(--spacing-xs)}.md\:me-1{margin-inline-end:calc(var(--spacing)*1)}.md\:me-2{margin-inline-end:calc(var(--spacing)*2)}.md\:me-2xl{margin-inline-end:var(--spacing-2xl)}.md\:me-2xs{margin-inline-end:var(--spacing-2xs)}.md\:me-3{margin-inline-end:calc(var(--spacing)*3)}.md\:me-3xl{margin-inline-end:var(--spacing-3xl)}.md\:me-3xs{margin-inline-end:var(--spacing-3xs)}.md\:me-4{margin-inline-end:calc(var(--spacing)*4)}.md\:me-auto{margin-inline-end:auto}.md\:me-lg{margin-inline-end:var(--spacing-lg)}.md\:me-md{margin-inline-end:var(--spacing-md)}.md\:me-sm{margin-inline-end:var(--spacing-sm)}.md\:me-xl{margin-inline-end:var(--spacing-xl)}.md\:me-xs{margin-inline-end:var(--spacing-xs)}.md\:mt-1{margin-top:calc(var(--spacing)*1)}.md\:mt-2{margin-top:calc(var(--spacing)*2)}.md\:mt-2xl{margin-top:var(--spacing-2xl)}.md\:mt-2xs{margin-top:var(--spacing-2xs)}.md\:mt-3{margin-top:calc(var(--spacing)*3)}.md\:mt-3xl{margin-top:var(--spacing-3xl)}.md\:mt-3xs{margin-top:var(--spacing-3xs)}.md\:mt-4{margin-top:calc(var(--spacing)*4)}.md\:mt-auto{margin-top:auto}.md\:mt-lg{margin-top:var(--spacing-lg)}.md\:mt-md{margin-top:var(--spacing-md)}.md\:mt-sm{margin-top:var(--spacing-sm)}.md\:mt-xl{margin-top:var(--spacing-xl)}.md\:mt-xs{margin-top:var(--spacing-xs)}.md\:mb-1{margin-bottom:calc(var(--spacing)*1)}.md\:mb-2{margin-bottom:calc(var(--spacing)*2)}.md\:mb-2xl{margin-bottom:var(--spacing-2xl)}.md\:mb-2xs{margin-bottom:var(--spacing-2xs)}.md\:mb-3{margin-bottom:calc(var(--spacing)*3)}.md\:mb-3xl{margin-bottom:var(--spacing-3xl)}.md\:mb-3xs{margin-bottom:var(--spacing-3xs)}.md\:mb-4{margin-bottom:calc(var(--spacing)*4)}.md\:mb-auto{margin-bottom:auto}.md\:mb-lg{margin-bottom:var(--spacing-lg)}.md\:mb-md{margin-bottom:var(--spacing-md)}.md\:mb-sm{margin-bottom:var(--spacing-sm)}.md\:mb-xl{margin-bottom:var(--spacing-xl)}.md\:mb-xs{margin-bottom:var(--spacing-xs)}.md\:block{display:block}.md\:flex{display:flex}.md\:grid{display:grid}.md\:hidden{display:none}.md\:hidden\!{display:none!important}.md\:inline{display:inline}.md\:inline-block{display:inline-block}.md\:inline-flex{display:inline-flex}.md\:h-auto{height:auto}.md\:h-dvh{height:100dvh}.md\:h-full{height:100%}.md\:h-screen{height:100vh}.md\:w-auto{width:auto}.md\:w-dvh{width:100dvh}.md\:w-full{width:100%}.md\:w-screen{width:100vw}.md\:flex-auto{flex:auto}.md\:flex-initial{flex:0 auto}.md\:flex-none{flex:none}.md\:grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.md\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}.md\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}.md\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}.md\:grid-cols-6{grid-template-columns:repeat(6,minmax(0,1fr))}.md\:grid-cols-7{grid-template-columns:repeat(7,minmax(0,1fr))}.md\:grid-cols-8{grid-template-columns:repeat(8,minmax(0,1fr))}.md\:grid-cols-9{grid-template-columns:repeat(9,minmax(0,1fr))}.md\:grid-cols-10{grid-template-columns:repeat(10,minmax(0,1fr))}.md\:grid-cols-11{grid-template-columns:repeat(11,minmax(0,1fr))}.md\:grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr))}.md\:flex-col{flex-direction:column}.md\:flex-col-reverse{flex-direction:column-reverse}.md\:flex-row{flex-direction:row}.md\:flex-row-reverse{flex-direction:row-reverse}.md\:flex-nowrap{flex-wrap:nowrap}.md\:flex-wrap{flex-wrap:wrap}.md\:items-baseline{align-items:baseline}.md\:items-center{align-items:center}.md\:items-end{align-items:flex-end}.md\:items-start{align-items:flex-start}.md\:items-stretch{align-items:stretch}.md\:justify-around{justify-content:space-around}.md\:justify-between{justify-content:space-between}.md\:justify-center{justify-content:center}.md\:justify-end{justify-content:flex-end}.md\:justify-evenly{justify-content:space-evenly}.md\:justify-normal{justify-content:normal}.md\:justify-start{justify-content:flex-start}.md\:justify-stretch{justify-content:stretch}.md\:btn-2xl{--t-btn-padding-x:1rem;--t-btn-padding-y:.625rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.625rem}.md\:btn-2xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.md\:btn-3xl{--t-btn-padding-x:1.25rem;--t-btn-padding-y:.875rem;border-radius:.5rem;gap:.5rem;font-size:1rem;line-height:1.625rem}.md\:btn-3xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.md\:btn-xl{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.375rem}.md\:btn-xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.md\:btn-lg{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;line-height:1.125rem}.md\:btn-lg.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.md\:gap-1{gap:calc(var(--spacing)*1)}.md\:gap-2{gap:calc(var(--spacing)*2)}.md\:gap-2xl{gap:var(--spacing-2xl)}.md\:gap-2xs{gap:var(--spacing-2xs)}.md\:gap-3{gap:calc(var(--spacing)*3)}.md\:gap-3xl{gap:var(--spacing-3xl)}.md\:gap-3xs{gap:var(--spacing-3xs)}.md\:gap-4{gap:calc(var(--spacing)*4)}.md\:gap-lg{gap:var(--spacing-lg)}.md\:gap-md{gap:var(--spacing-md)}.md\:gap-sm{gap:var(--spacing-sm)}.md\:gap-xl{gap:var(--spacing-xl)}.md\:gap-xs{gap:var(--spacing-xs)}.md\:self-auto{align-self:auto}.md\:self-baseline{align-self:baseline}.md\:self-center{align-self:center}.md\:self-end{align-self:flex-end}.md\:self-start{align-self:flex-start}.md\:self-stretch{align-self:stretch}.md\:truncate{text-overflow:ellipsis;white-space:nowrap;overflow:hidden}.md\:overflow-auto{overflow:auto}.md\:overflow-clip{overflow:clip}.md\:overflow-hidden{overflow:hidden}.md\:overflow-scroll{overflow:scroll}.md\:overflow-visible{overflow:visible}.md\:rounded-2xl{border-radius:var(--radius-2xl)}.md\:rounded-3xl{border-radius:var(--radius-3xl)}.md\:rounded-4xl{border-radius:var(--radius-4xl)}.md\:rounded-full{border-radius:3.40282e38px}.md\:rounded-lg{border-radius:var(--radius-lg)}.md\:rounded-md{border-radius:var(--radius-md)}.md\:rounded-sm{border-radius:var(--radius-sm)}.md\:rounded-xl{border-radius:var(--radius-xl)}.md\:rounded-xs{border-radius:var(--radius-xs)}.md\:p-1{padding:calc(var(--spacing)*1)}.md\:p-2{padding:calc(var(--spacing)*2)}.md\:p-2xl{padding:var(--spacing-2xl)}.md\:p-2xs{padding:var(--spacing-2xs)}.md\:p-3{padding:calc(var(--spacing)*3)}.md\:p-3xl{padding:var(--spacing-3xl)}.md\:p-3xs{padding:var(--spacing-3xs)}.md\:p-4{padding:calc(var(--spacing)*4)}.md\:p-lg{padding:var(--spacing-lg)}.md\:p-md{padding:var(--spacing-md)}.md\:p-sm{padding:var(--spacing-sm)}.md\:p-xl{padding:var(--spacing-xl)}.md\:p-xs{padding:var(--spacing-xs)}.md\:px-1{padding-inline:calc(var(--spacing)*1)}.md\:px-2{padding-inline:calc(var(--spacing)*2)}.md\:px-2xl{padding-inline:var(--spacing-2xl)}.md\:px-2xs{padding-inline:var(--spacing-2xs)}.md\:px-3{padding-inline:calc(var(--spacing)*3)}.md\:px-3xl{padding-inline:var(--spacing-3xl)}.md\:px-3xs{padding-inline:var(--spacing-3xs)}.md\:px-4{padding-inline:calc(var(--spacing)*4)}.md\:px-lg{padding-inline:var(--spacing-lg)}.md\:px-md{padding-inline:var(--spacing-md)}.md\:px-sm{padding-inline:var(--spacing-sm)}.md\:px-xl{padding-inline:var(--spacing-xl)}.md\:px-xs{padding-inline:var(--spacing-xs)}.md\:py-1{padding-block:calc(var(--spacing)*1)}.md\:py-2{padding-block:calc(var(--spacing)*2)}.md\:py-2xl{padding-block:var(--spacing-2xl)}.md\:py-2xs{padding-block:var(--spacing-2xs)}.md\:py-3{padding-block:calc(var(--spacing)*3)}.md\:py-3xl{padding-block:var(--spacing-3xl)}.md\:py-3xs{padding-block:var(--spacing-3xs)}.md\:py-4{padding-block:calc(var(--spacing)*4)}.md\:py-lg{padding-block:var(--spacing-lg)}.md\:py-md{padding-block:var(--spacing-md)}.md\:py-sm{padding-block:var(--spacing-sm)}.md\:py-xl{padding-block:var(--spacing-xl)}.md\:py-xs{padding-block:var(--spacing-xs)}.md\:ps-1{padding-inline-start:calc(var(--spacing)*1)}.md\:ps-2{padding-inline-start:calc(var(--spacing)*2)}.md\:ps-2xl{padding-inline-start:var(--spacing-2xl)}.md\:ps-2xs{padding-inline-start:var(--spacing-2xs)}.md\:ps-3{padding-inline-start:calc(var(--spacing)*3)}.md\:ps-3xl{padding-inline-start:var(--spacing-3xl)}.md\:ps-3xs{padding-inline-start:var(--spacing-3xs)}.md\:ps-4{padding-inline-start:calc(var(--spacing)*4)}.md\:ps-lg{padding-inline-start:var(--spacing-lg)}.md\:ps-md{padding-inline-start:var(--spacing-md)}.md\:ps-sm{padding-inline-start:var(--spacing-sm)}.md\:ps-xl{padding-inline-start:var(--spacing-xl)}.md\:ps-xs{padding-inline-start:var(--spacing-xs)}.md\:pe-1{padding-inline-end:calc(var(--spacing)*1)}.md\:pe-2{padding-inline-end:calc(var(--spacing)*2)}.md\:pe-2xl{padding-inline-end:var(--spacing-2xl)}.md\:pe-2xs{padding-inline-end:var(--spacing-2xs)}.md\:pe-3{padding-inline-end:calc(var(--spacing)*3)}.md\:pe-3xl{padding-inline-end:var(--spacing-3xl)}.md\:pe-3xs{padding-inline-end:var(--spacing-3xs)}.md\:pe-4{padding-inline-end:calc(var(--spacing)*4)}.md\:pe-lg{padding-inline-end:var(--spacing-lg)}.md\:pe-md{padding-inline-end:var(--spacing-md)}.md\:pe-sm{padding-inline-end:var(--spacing-sm)}.md\:pe-xl{padding-inline-end:var(--spacing-xl)}.md\:pe-xs{padding-inline-end:var(--spacing-xs)}.md\:pt-1{padding-top:calc(var(--spacing)*1)}.md\:pt-2{padding-top:calc(var(--spacing)*2)}.md\:pt-2xl{padding-top:var(--spacing-2xl)}.md\:pt-2xs{padding-top:var(--spacing-2xs)}.md\:pt-3{padding-top:calc(var(--spacing)*3)}.md\:pt-3xl{padding-top:var(--spacing-3xl)}.md\:pt-3xs{padding-top:var(--spacing-3xs)}.md\:pt-4{padding-top:calc(var(--spacing)*4)}.md\:pt-lg{padding-top:var(--spacing-lg)}.md\:pt-md{padding-top:var(--spacing-md)}.md\:pt-sm{padding-top:var(--spacing-sm)}.md\:pt-xl{padding-top:var(--spacing-xl)}.md\:pt-xs{padding-top:var(--spacing-xs)}.md\:pb-1{padding-bottom:calc(var(--spacing)*1)}.md\:pb-2{padding-bottom:calc(var(--spacing)*2)}.md\:pb-2xl{padding-bottom:var(--spacing-2xl)}.md\:pb-2xs{padding-bottom:var(--spacing-2xs)}.md\:pb-3{padding-bottom:calc(var(--spacing)*3)}.md\:pb-3xl{padding-bottom:var(--spacing-3xl)}.md\:pb-3xs{padding-bottom:var(--spacing-3xs)}.md\:pb-4{padding-bottom:calc(var(--spacing)*4)}.md\:pb-lg{padding-bottom:var(--spacing-lg)}.md\:pb-md{padding-bottom:var(--spacing-md)}.md\:pb-sm{padding-bottom:var(--spacing-sm)}.md\:pb-xl{padding-bottom:var(--spacing-xl)}.md\:pb-xs{padding-bottom:var(--spacing-xs)}.md\:text-center{text-align:center}.md\:text-end{text-align:end}.md\:text-justify{text-align:justify}.md\:text-start{text-align:start}.md\:btn-xs{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;font-size:.75rem;line-height:.875rem}.md\:btn-xs.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.md\:text-2xl{font-size:var(--text-2xl);line-height:var(--tw-leading,var(--text-2xl--line-height))}.md\:text-3xl{font-size:var(--text-3xl);line-height:var(--tw-leading,var(--text-3xl--line-height))}.md\:text-4xl{font-size:var(--text-4xl);line-height:var(--tw-leading,var(--text-4xl--line-height))}.md\:text-base{font-size:var(--text-base);line-height:var(--tw-leading,var(--text-base--line-height))}.md\:text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.md\:text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.md\:text-xl{font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height))}.md\:text-xs{font-size:var(--text-xs);line-height:var(--tw-leading,var(--text-xs--line-height))}.md\:text-2xs{font-size:var(--text-2xs)}.md\:btn-sm{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;line-height:1.125rem}.md\:btn-sm.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.md\:leading-2xl{--tw-leading:var(--spacing-2xl);line-height:var(--spacing-2xl)}.md\:leading-3xl{--tw-leading:var(--spacing-3xl);line-height:var(--spacing-3xl)}.md\:leading-lg{--tw-leading:var(--spacing-lg);line-height:var(--spacing-lg)}.md\:leading-sm{--tw-leading:var(--spacing-sm);line-height:var(--spacing-sm)}.md\:leading-xl{--tw-leading:var(--spacing-xl);line-height:var(--spacing-xl)}.md\:leading-xs{--tw-leading:var(--spacing-xs);line-height:var(--spacing-xs)}.md\:text-clip{text-overflow:clip}.md\:text-ellipsis{text-overflow:ellipsis}.md\:italic{font-style:italic}}@media (min-width:64rem){.lg\:absolute{position:absolute}.lg\:fixed{position:fixed}.lg\:relative{position:relative}.lg\:static{position:static}.lg\:sticky{position:sticky}.lg\:col-span-1{grid-column:span 1/span 1}.lg\:col-span-2{grid-column:span 2/span 2}.lg\:col-span-3{grid-column:span 3/span 3}.lg\:col-span-4{grid-column:span 4/span 4}.lg\:col-span-5{grid-column:span 5/span 5}.lg\:col-span-6{grid-column:span 6/span 6}.lg\:col-span-7{grid-column:span 7/span 7}.lg\:col-span-8{grid-column:span 8/span 8}.lg\:col-span-9{grid-column:span 9/span 9}.lg\:col-span-10{grid-column:span 10/span 10}.lg\:col-span-11{grid-column:span 11/span 11}.lg\:col-span-12{grid-column:span 12/span 12}.lg\:m-1{margin:calc(var(--spacing)*1)}.lg\:m-2{margin:calc(var(--spacing)*2)}.lg\:m-2xl{margin:var(--spacing-2xl)}.lg\:m-2xs{margin:var(--spacing-2xs)}.lg\:m-3{margin:calc(var(--spacing)*3)}.lg\:m-3xl{margin:var(--spacing-3xl)}.lg\:m-3xs{margin:var(--spacing-3xs)}.lg\:m-4{margin:calc(var(--spacing)*4)}.lg\:m-auto{margin:auto}.lg\:m-lg{margin:var(--spacing-lg)}.lg\:m-md{margin:var(--spacing-md)}.lg\:m-sm{margin:var(--spacing-sm)}.lg\:m-xl{margin:var(--spacing-xl)}.lg\:m-xs{margin:var(--spacing-xs)}.lg\:mx-1{margin-inline:calc(var(--spacing)*1)}.lg\:mx-2{margin-inline:calc(var(--spacing)*2)}.lg\:mx-2xl{margin-inline:var(--spacing-2xl)}.lg\:mx-2xs{margin-inline:var(--spacing-2xs)}.lg\:mx-3{margin-inline:calc(var(--spacing)*3)}.lg\:mx-3xl{margin-inline:var(--spacing-3xl)}.lg\:mx-3xs{margin-inline:var(--spacing-3xs)}.lg\:mx-4{margin-inline:calc(var(--spacing)*4)}.lg\:mx-auto{margin-inline:auto}.lg\:mx-lg{margin-inline:var(--spacing-lg)}.lg\:mx-md{margin-inline:var(--spacing-md)}.lg\:mx-sm{margin-inline:var(--spacing-sm)}.lg\:mx-xl{margin-inline:var(--spacing-xl)}.lg\:mx-xs{margin-inline:var(--spacing-xs)}.lg\:my-1{margin-block:calc(var(--spacing)*1)}.lg\:my-2{margin-block:calc(var(--spacing)*2)}.lg\:my-2xl{margin-block:var(--spacing-2xl)}.lg\:my-2xs{margin-block:var(--spacing-2xs)}.lg\:my-3{margin-block:calc(var(--spacing)*3)}.lg\:my-3xl{margin-block:var(--spacing-3xl)}.lg\:my-3xs{margin-block:var(--spacing-3xs)}.lg\:my-4{margin-block:calc(var(--spacing)*4)}.lg\:my-auto{margin-block:auto}.lg\:my-lg{margin-block:var(--spacing-lg)}.lg\:my-md{margin-block:var(--spacing-md)}.lg\:my-sm{margin-block:var(--spacing-sm)}.lg\:my-xl{margin-block:var(--spacing-xl)}.lg\:my-xs{margin-block:var(--spacing-xs)}.lg\:ms-1{margin-inline-start:calc(var(--spacing)*1)}.lg\:ms-2{margin-inline-start:calc(var(--spacing)*2)}.lg\:ms-2xl{margin-inline-start:var(--spacing-2xl)}.lg\:ms-2xs{margin-inline-start:var(--spacing-2xs)}.lg\:ms-3{margin-inline-start:calc(var(--spacing)*3)}.lg\:ms-3xl{margin-inline-start:var(--spacing-3xl)}.lg\:ms-3xs{margin-inline-start:var(--spacing-3xs)}.lg\:ms-4{margin-inline-start:calc(var(--spacing)*4)}.lg\:ms-auto{margin-inline-start:auto}.lg\:ms-lg{margin-inline-start:var(--spacing-lg)}.lg\:ms-md{margin-inline-start:var(--spacing-md)}.lg\:ms-sm{margin-inline-start:var(--spacing-sm)}.lg\:ms-xl{margin-inline-start:var(--spacing-xl)}.lg\:ms-xs{margin-inline-start:var(--spacing-xs)}.lg\:me-1{margin-inline-end:calc(var(--spacing)*1)}.lg\:me-2{margin-inline-end:calc(var(--spacing)*2)}.lg\:me-2xl{margin-inline-end:var(--spacing-2xl)}.lg\:me-2xs{margin-inline-end:var(--spacing-2xs)}.lg\:me-3{margin-inline-end:calc(var(--spacing)*3)}.lg\:me-3xl{margin-inline-end:var(--spacing-3xl)}.lg\:me-3xs{margin-inline-end:var(--spacing-3xs)}.lg\:me-4{margin-inline-end:calc(var(--spacing)*4)}.lg\:me-auto{margin-inline-end:auto}.lg\:me-lg{margin-inline-end:var(--spacing-lg)}.lg\:me-md{margin-inline-end:var(--spacing-md)}.lg\:me-sm{margin-inline-end:var(--spacing-sm)}.lg\:me-xl{margin-inline-end:var(--spacing-xl)}.lg\:me-xs{margin-inline-end:var(--spacing-xs)}.lg\:mt-1{margin-top:calc(var(--spacing)*1)}.lg\:mt-2{margin-top:calc(var(--spacing)*2)}.lg\:mt-2xl{margin-top:var(--spacing-2xl)}.lg\:mt-2xs{margin-top:var(--spacing-2xs)}.lg\:mt-3{margin-top:calc(var(--spacing)*3)}.lg\:mt-3xl{margin-top:var(--spacing-3xl)}.lg\:mt-3xs{margin-top:var(--spacing-3xs)}.lg\:mt-4{margin-top:calc(var(--spacing)*4)}.lg\:mt-auto{margin-top:auto}.lg\:mt-lg{margin-top:var(--spacing-lg)}.lg\:mt-md{margin-top:var(--spacing-md)}.lg\:mt-sm{margin-top:var(--spacing-sm)}.lg\:mt-xl{margin-top:var(--spacing-xl)}.lg\:mt-xs{margin-top:var(--spacing-xs)}.lg\:mb-1{margin-bottom:calc(var(--spacing)*1)}.lg\:mb-2{margin-bottom:calc(var(--spacing)*2)}.lg\:mb-2xl{margin-bottom:var(--spacing-2xl)}.lg\:mb-2xs{margin-bottom:var(--spacing-2xs)}.lg\:mb-3{margin-bottom:calc(var(--spacing)*3)}.lg\:mb-3xl{margin-bottom:var(--spacing-3xl)}.lg\:mb-3xs{margin-bottom:var(--spacing-3xs)}.lg\:mb-4{margin-bottom:calc(var(--spacing)*4)}.lg\:mb-auto{margin-bottom:auto}.lg\:mb-lg{margin-bottom:var(--spacing-lg)}.lg\:mb-md{margin-bottom:var(--spacing-md)}.lg\:mb-sm{margin-bottom:var(--spacing-sm)}.lg\:mb-xl{margin-bottom:var(--spacing-xl)}.lg\:mb-xs{margin-bottom:var(--spacing-xs)}.lg\:block{display:block}.lg\:flex{display:flex}.lg\:grid{display:grid}.lg\:hidden{display:none}.lg\:hidden\!{display:none!important}.lg\:inline{display:inline}.lg\:inline-block{display:inline-block}.lg\:inline-flex{display:inline-flex}.lg\:h-auto{height:auto}.lg\:h-dvh{height:100dvh}.lg\:h-full{height:100%}.lg\:h-screen{height:100vh}.lg\:w-auto{width:auto}.lg\:w-dvh{width:100dvh}.lg\:w-full{width:100%}.lg\:w-screen{width:100vw}.lg\:flex-auto{flex:auto}.lg\:flex-initial{flex:0 auto}.lg\:flex-none{flex:none}.lg\:grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.lg\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.lg\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}.lg\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}.lg\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}.lg\:grid-cols-6{grid-template-columns:repeat(6,minmax(0,1fr))}.lg\:grid-cols-7{grid-template-columns:repeat(7,minmax(0,1fr))}.lg\:grid-cols-8{grid-template-columns:repeat(8,minmax(0,1fr))}.lg\:grid-cols-9{grid-template-columns:repeat(9,minmax(0,1fr))}.lg\:grid-cols-10{grid-template-columns:repeat(10,minmax(0,1fr))}.lg\:grid-cols-11{grid-template-columns:repeat(11,minmax(0,1fr))}.lg\:grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr))}.lg\:flex-col{flex-direction:column}.lg\:flex-col-reverse{flex-direction:column-reverse}.lg\:flex-row{flex-direction:row}.lg\:flex-row-reverse{flex-direction:row-reverse}.lg\:flex-nowrap{flex-wrap:nowrap}.lg\:flex-wrap{flex-wrap:wrap}.lg\:items-baseline{align-items:baseline}.lg\:items-center{align-items:center}.lg\:items-end{align-items:flex-end}.lg\:items-start{align-items:flex-start}.lg\:items-stretch{align-items:stretch}.lg\:justify-around{justify-content:space-around}.lg\:justify-between{justify-content:space-between}.lg\:justify-center{justify-content:center}.lg\:justify-end{justify-content:flex-end}.lg\:justify-evenly{justify-content:space-evenly}.lg\:justify-normal{justify-content:normal}.lg\:justify-start{justify-content:flex-start}.lg\:justify-stretch{justify-content:stretch}.lg\:btn-2xl{--t-btn-padding-x:1rem;--t-btn-padding-y:.625rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.625rem}.lg\:btn-2xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.lg\:btn-3xl{--t-btn-padding-x:1.25rem;--t-btn-padding-y:.875rem;border-radius:.5rem;gap:.5rem;font-size:1rem;line-height:1.625rem}.lg\:btn-3xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.lg\:btn-xl{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.375rem}.lg\:btn-xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.lg\:btn-lg{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;line-height:1.125rem}.lg\:btn-lg.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.lg\:gap-1{gap:calc(var(--spacing)*1)}.lg\:gap-2{gap:calc(var(--spacing)*2)}.lg\:gap-2xl{gap:var(--spacing-2xl)}.lg\:gap-2xs{gap:var(--spacing-2xs)}.lg\:gap-3{gap:calc(var(--spacing)*3)}.lg\:gap-3xl{gap:var(--spacing-3xl)}.lg\:gap-3xs{gap:var(--spacing-3xs)}.lg\:gap-4{gap:calc(var(--spacing)*4)}.lg\:gap-lg{gap:var(--spacing-lg)}.lg\:gap-md{gap:var(--spacing-md)}.lg\:gap-sm{gap:var(--spacing-sm)}.lg\:gap-xl{gap:var(--spacing-xl)}.lg\:gap-xs{gap:var(--spacing-xs)}.lg\:self-auto{align-self:auto}.lg\:self-baseline{align-self:baseline}.lg\:self-center{align-self:center}.lg\:self-end{align-self:flex-end}.lg\:self-start{align-self:flex-start}.lg\:self-stretch{align-self:stretch}.lg\:truncate{text-overflow:ellipsis;white-space:nowrap;overflow:hidden}.lg\:overflow-auto{overflow:auto}.lg\:overflow-clip{overflow:clip}.lg\:overflow-hidden{overflow:hidden}.lg\:overflow-scroll{overflow:scroll}.lg\:overflow-visible{overflow:visible}.lg\:rounded-2xl{border-radius:var(--radius-2xl)}.lg\:rounded-3xl{border-radius:var(--radius-3xl)}.lg\:rounded-4xl{border-radius:var(--radius-4xl)}.lg\:rounded-full{border-radius:3.40282e38px}.lg\:rounded-lg{border-radius:var(--radius-lg)}.lg\:rounded-md{border-radius:var(--radius-md)}.lg\:rounded-sm{border-radius:var(--radius-sm)}.lg\:rounded-xl{border-radius:var(--radius-xl)}.lg\:rounded-xs{border-radius:var(--radius-xs)}.lg\:p-1{padding:calc(var(--spacing)*1)}.lg\:p-2{padding:calc(var(--spacing)*2)}.lg\:p-2xl{padding:var(--spacing-2xl)}.lg\:p-2xs{padding:var(--spacing-2xs)}.lg\:p-3{padding:calc(var(--spacing)*3)}.lg\:p-3xl{padding:var(--spacing-3xl)}.lg\:p-3xs{padding:var(--spacing-3xs)}.lg\:p-4{padding:calc(var(--spacing)*4)}.lg\:p-lg{padding:var(--spacing-lg)}.lg\:p-md{padding:var(--spacing-md)}.lg\:p-sm{padding:var(--spacing-sm)}.lg\:p-xl{padding:var(--spacing-xl)}.lg\:p-xs{padding:var(--spacing-xs)}.lg\:px-1{padding-inline:calc(var(--spacing)*1)}.lg\:px-2{padding-inline:calc(var(--spacing)*2)}.lg\:px-2xl{padding-inline:var(--spacing-2xl)}.lg\:px-2xs{padding-inline:var(--spacing-2xs)}.lg\:px-3{padding-inline:calc(var(--spacing)*3)}.lg\:px-3xl{padding-inline:var(--spacing-3xl)}.lg\:px-3xs{padding-inline:var(--spacing-3xs)}.lg\:px-4{padding-inline:calc(var(--spacing)*4)}.lg\:px-lg{padding-inline:var(--spacing-lg)}.lg\:px-md{padding-inline:var(--spacing-md)}.lg\:px-sm{padding-inline:var(--spacing-sm)}.lg\:px-xl{padding-inline:var(--spacing-xl)}.lg\:px-xs{padding-inline:var(--spacing-xs)}.lg\:py-1{padding-block:calc(var(--spacing)*1)}.lg\:py-2{padding-block:calc(var(--spacing)*2)}.lg\:py-2xl{padding-block:var(--spacing-2xl)}.lg\:py-2xs{padding-block:var(--spacing-2xs)}.lg\:py-3{padding-block:calc(var(--spacing)*3)}.lg\:py-3xl{padding-block:var(--spacing-3xl)}.lg\:py-3xs{padding-block:var(--spacing-3xs)}.lg\:py-4{padding-block:calc(var(--spacing)*4)}.lg\:py-lg{padding-block:var(--spacing-lg)}.lg\:py-md{padding-block:var(--spacing-md)}.lg\:py-sm{padding-block:var(--spacing-sm)}.lg\:py-xl{padding-block:var(--spacing-xl)}.lg\:py-xs{padding-block:var(--spacing-xs)}.lg\:ps-1{padding-inline-start:calc(var(--spacing)*1)}.lg\:ps-2{padding-inline-start:calc(var(--spacing)*2)}.lg\:ps-2xl{padding-inline-start:var(--spacing-2xl)}.lg\:ps-2xs{padding-inline-start:var(--spacing-2xs)}.lg\:ps-3{padding-inline-start:calc(var(--spacing)*3)}.lg\:ps-3xl{padding-inline-start:var(--spacing-3xl)}.lg\:ps-3xs{padding-inline-start:var(--spacing-3xs)}.lg\:ps-4{padding-inline-start:calc(var(--spacing)*4)}.lg\:ps-lg{padding-inline-start:var(--spacing-lg)}.lg\:ps-md{padding-inline-start:var(--spacing-md)}.lg\:ps-sm{padding-inline-start:var(--spacing-sm)}.lg\:ps-xl{padding-inline-start:var(--spacing-xl)}.lg\:ps-xs{padding-inline-start:var(--spacing-xs)}.lg\:pe-1{padding-inline-end:calc(var(--spacing)*1)}.lg\:pe-2{padding-inline-end:calc(var(--spacing)*2)}.lg\:pe-2xl{padding-inline-end:var(--spacing-2xl)}.lg\:pe-2xs{padding-inline-end:var(--spacing-2xs)}.lg\:pe-3{padding-inline-end:calc(var(--spacing)*3)}.lg\:pe-3xl{padding-inline-end:var(--spacing-3xl)}.lg\:pe-3xs{padding-inline-end:var(--spacing-3xs)}.lg\:pe-4{padding-inline-end:calc(var(--spacing)*4)}.lg\:pe-lg{padding-inline-end:var(--spacing-lg)}.lg\:pe-md{padding-inline-end:var(--spacing-md)}.lg\:pe-sm{padding-inline-end:var(--spacing-sm)}.lg\:pe-xl{padding-inline-end:var(--spacing-xl)}.lg\:pe-xs{padding-inline-end:var(--spacing-xs)}.lg\:pt-1{padding-top:calc(var(--spacing)*1)}.lg\:pt-2{padding-top:calc(var(--spacing)*2)}.lg\:pt-2xl{padding-top:var(--spacing-2xl)}.lg\:pt-2xs{padding-top:var(--spacing-2xs)}.lg\:pt-3{padding-top:calc(var(--spacing)*3)}.lg\:pt-3xl{padding-top:var(--spacing-3xl)}.lg\:pt-3xs{padding-top:var(--spacing-3xs)}.lg\:pt-4{padding-top:calc(var(--spacing)*4)}.lg\:pt-lg{padding-top:var(--spacing-lg)}.lg\:pt-md{padding-top:var(--spacing-md)}.lg\:pt-sm{padding-top:var(--spacing-sm)}.lg\:pt-xl{padding-top:var(--spacing-xl)}.lg\:pt-xs{padding-top:var(--spacing-xs)}.lg\:pb-1{padding-bottom:calc(var(--spacing)*1)}.lg\:pb-2{padding-bottom:calc(var(--spacing)*2)}.lg\:pb-2xl{padding-bottom:var(--spacing-2xl)}.lg\:pb-2xs{padding-bottom:var(--spacing-2xs)}.lg\:pb-3{padding-bottom:calc(var(--spacing)*3)}.lg\:pb-3xl{padding-bottom:var(--spacing-3xl)}.lg\:pb-3xs{padding-bottom:var(--spacing-3xs)}.lg\:pb-4{padding-bottom:calc(var(--spacing)*4)}.lg\:pb-lg{padding-bottom:var(--spacing-lg)}.lg\:pb-md{padding-bottom:var(--spacing-md)}.lg\:pb-sm{padding-bottom:var(--spacing-sm)}.lg\:pb-xl{padding-bottom:var(--spacing-xl)}.lg\:pb-xs{padding-bottom:var(--spacing-xs)}.lg\:text-center{text-align:center}.lg\:text-end{text-align:end}.lg\:text-justify{text-align:justify}.lg\:text-start{text-align:start}.lg\:btn-xs{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;font-size:.75rem;line-height:.875rem}.lg\:btn-xs.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.lg\:text-2xl{font-size:var(--text-2xl);line-height:var(--tw-leading,var(--text-2xl--line-height))}.lg\:text-3xl{font-size:var(--text-3xl);line-height:var(--tw-leading,var(--text-3xl--line-height))}.lg\:text-4xl{font-size:var(--text-4xl);line-height:var(--tw-leading,var(--text-4xl--line-height))}.lg\:text-base{font-size:var(--text-base);line-height:var(--tw-leading,var(--text-base--line-height))}.lg\:text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.lg\:text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.lg\:text-xl{font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height))}.lg\:text-xs{font-size:var(--text-xs);line-height:var(--tw-leading,var(--text-xs--line-height))}.lg\:text-2xs{font-size:var(--text-2xs)}.lg\:btn-sm{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;line-height:1.125rem}.lg\:btn-sm.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.lg\:leading-2xl{--tw-leading:var(--spacing-2xl);line-height:var(--spacing-2xl)}.lg\:leading-3xl{--tw-leading:var(--spacing-3xl);line-height:var(--spacing-3xl)}.lg\:leading-lg{--tw-leading:var(--spacing-lg);line-height:var(--spacing-lg)}.lg\:leading-sm{--tw-leading:var(--spacing-sm);line-height:var(--spacing-sm)}.lg\:leading-xl{--tw-leading:var(--spacing-xl);line-height:var(--spacing-xl)}.lg\:leading-xs{--tw-leading:var(--spacing-xs);line-height:var(--spacing-xs)}.lg\:text-clip{text-overflow:clip}.lg\:text-ellipsis{text-overflow:ellipsis}.lg\:italic{font-style:italic}}@media (min-width:80rem){.xl\:absolute{position:absolute}.xl\:fixed{position:fixed}.xl\:relative{position:relative}.xl\:static{position:static}.xl\:sticky{position:sticky}.xl\:col-span-1{grid-column:span 1/span 1}.xl\:col-span-2{grid-column:span 2/span 2}.xl\:col-span-3{grid-column:span 3/span 3}.xl\:col-span-4{grid-column:span 4/span 4}.xl\:col-span-5{grid-column:span 5/span 5}.xl\:col-span-6{grid-column:span 6/span 6}.xl\:col-span-7{grid-column:span 7/span 7}.xl\:col-span-8{grid-column:span 8/span 8}.xl\:col-span-9{grid-column:span 9/span 9}.xl\:col-span-10{grid-column:span 10/span 10}.xl\:col-span-11{grid-column:span 11/span 11}.xl\:col-span-12{grid-column:span 12/span 12}.xl\:m-1{margin:calc(var(--spacing)*1)}.xl\:m-2{margin:calc(var(--spacing)*2)}.xl\:m-2xl{margin:var(--spacing-2xl)}.xl\:m-2xs{margin:var(--spacing-2xs)}.xl\:m-3{margin:calc(var(--spacing)*3)}.xl\:m-3xl{margin:var(--spacing-3xl)}.xl\:m-3xs{margin:var(--spacing-3xs)}.xl\:m-4{margin:calc(var(--spacing)*4)}.xl\:m-auto{margin:auto}.xl\:m-lg{margin:var(--spacing-lg)}.xl\:m-md{margin:var(--spacing-md)}.xl\:m-sm{margin:var(--spacing-sm)}.xl\:m-xl{margin:var(--spacing-xl)}.xl\:m-xs{margin:var(--spacing-xs)}.xl\:mx-1{margin-inline:calc(var(--spacing)*1)}.xl\:mx-2{margin-inline:calc(var(--spacing)*2)}.xl\:mx-2xl{margin-inline:var(--spacing-2xl)}.xl\:mx-2xs{margin-inline:var(--spacing-2xs)}.xl\:mx-3{margin-inline:calc(var(--spacing)*3)}.xl\:mx-3xl{margin-inline:var(--spacing-3xl)}.xl\:mx-3xs{margin-inline:var(--spacing-3xs)}.xl\:mx-4{margin-inline:calc(var(--spacing)*4)}.xl\:mx-auto{margin-inline:auto}.xl\:mx-lg{margin-inline:var(--spacing-lg)}.xl\:mx-md{margin-inline:var(--spacing-md)}.xl\:mx-sm{margin-inline:var(--spacing-sm)}.xl\:mx-xl{margin-inline:var(--spacing-xl)}.xl\:mx-xs{margin-inline:var(--spacing-xs)}.xl\:my-1{margin-block:calc(var(--spacing)*1)}.xl\:my-2{margin-block:calc(var(--spacing)*2)}.xl\:my-2xl{margin-block:var(--spacing-2xl)}.xl\:my-2xs{margin-block:var(--spacing-2xs)}.xl\:my-3{margin-block:calc(var(--spacing)*3)}.xl\:my-3xl{margin-block:var(--spacing-3xl)}.xl\:my-3xs{margin-block:var(--spacing-3xs)}.xl\:my-4{margin-block:calc(var(--spacing)*4)}.xl\:my-auto{margin-block:auto}.xl\:my-lg{margin-block:var(--spacing-lg)}.xl\:my-md{margin-block:var(--spacing-md)}.xl\:my-sm{margin-block:var(--spacing-sm)}.xl\:my-xl{margin-block:var(--spacing-xl)}.xl\:my-xs{margin-block:var(--spacing-xs)}.xl\:ms-1{margin-inline-start:calc(var(--spacing)*1)}.xl\:ms-2{margin-inline-start:calc(var(--spacing)*2)}.xl\:ms-2xl{margin-inline-start:var(--spacing-2xl)}.xl\:ms-2xs{margin-inline-start:var(--spacing-2xs)}.xl\:ms-3{margin-inline-start:calc(var(--spacing)*3)}.xl\:ms-3xl{margin-inline-start:var(--spacing-3xl)}.xl\:ms-3xs{margin-inline-start:var(--spacing-3xs)}.xl\:ms-4{margin-inline-start:calc(var(--spacing)*4)}.xl\:ms-auto{margin-inline-start:auto}.xl\:ms-lg{margin-inline-start:var(--spacing-lg)}.xl\:ms-md{margin-inline-start:var(--spacing-md)}.xl\:ms-sm{margin-inline-start:var(--spacing-sm)}.xl\:ms-xl{margin-inline-start:var(--spacing-xl)}.xl\:ms-xs{margin-inline-start:var(--spacing-xs)}.xl\:me-1{margin-inline-end:calc(var(--spacing)*1)}.xl\:me-2{margin-inline-end:calc(var(--spacing)*2)}.xl\:me-2xl{margin-inline-end:var(--spacing-2xl)}.xl\:me-2xs{margin-inline-end:var(--spacing-2xs)}.xl\:me-3{margin-inline-end:calc(var(--spacing)*3)}.xl\:me-3xl{margin-inline-end:var(--spacing-3xl)}.xl\:me-3xs{margin-inline-end:var(--spacing-3xs)}.xl\:me-4{margin-inline-end:calc(var(--spacing)*4)}.xl\:me-auto{margin-inline-end:auto}.xl\:me-lg{margin-inline-end:var(--spacing-lg)}.xl\:me-md{margin-inline-end:var(--spacing-md)}.xl\:me-sm{margin-inline-end:var(--spacing-sm)}.xl\:me-xl{margin-inline-end:var(--spacing-xl)}.xl\:me-xs{margin-inline-end:var(--spacing-xs)}.xl\:mt-1{margin-top:calc(var(--spacing)*1)}.xl\:mt-2{margin-top:calc(var(--spacing)*2)}.xl\:mt-2xl{margin-top:var(--spacing-2xl)}.xl\:mt-2xs{margin-top:var(--spacing-2xs)}.xl\:mt-3{margin-top:calc(var(--spacing)*3)}.xl\:mt-3xl{margin-top:var(--spacing-3xl)}.xl\:mt-3xs{margin-top:var(--spacing-3xs)}.xl\:mt-4{margin-top:calc(var(--spacing)*4)}.xl\:mt-auto{margin-top:auto}.xl\:mt-lg{margin-top:var(--spacing-lg)}.xl\:mt-md{margin-top:var(--spacing-md)}.xl\:mt-sm{margin-top:var(--spacing-sm)}.xl\:mt-xl{margin-top:var(--spacing-xl)}.xl\:mt-xs{margin-top:var(--spacing-xs)}.xl\:mb-1{margin-bottom:calc(var(--spacing)*1)}.xl\:mb-2{margin-bottom:calc(var(--spacing)*2)}.xl\:mb-2xl{margin-bottom:var(--spacing-2xl)}.xl\:mb-2xs{margin-bottom:var(--spacing-2xs)}.xl\:mb-3{margin-bottom:calc(var(--spacing)*3)}.xl\:mb-3xl{margin-bottom:var(--spacing-3xl)}.xl\:mb-3xs{margin-bottom:var(--spacing-3xs)}.xl\:mb-4{margin-bottom:calc(var(--spacing)*4)}.xl\:mb-auto{margin-bottom:auto}.xl\:mb-lg{margin-bottom:var(--spacing-lg)}.xl\:mb-md{margin-bottom:var(--spacing-md)}.xl\:mb-sm{margin-bottom:var(--spacing-sm)}.xl\:mb-xl{margin-bottom:var(--spacing-xl)}.xl\:mb-xs{margin-bottom:var(--spacing-xs)}.xl\:block{display:block}.xl\:flex{display:flex}.xl\:grid{display:grid}.xl\:hidden{display:none}.xl\:hidden\!{display:none!important}.xl\:inline{display:inline}.xl\:inline-block{display:inline-block}.xl\:inline-flex{display:inline-flex}.xl\:h-auto{height:auto}.xl\:h-dvh{height:100dvh}.xl\:h-full{height:100%}.xl\:h-screen{height:100vh}.xl\:w-auto{width:auto}.xl\:w-dvh{width:100dvh}.xl\:w-full{width:100%}.xl\:w-screen{width:100vw}.xl\:flex-auto{flex:auto}.xl\:flex-initial{flex:0 auto}.xl\:flex-none{flex:none}.xl\:grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.xl\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.xl\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}.xl\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}.xl\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}.xl\:grid-cols-6{grid-template-columns:repeat(6,minmax(0,1fr))}.xl\:grid-cols-7{grid-template-columns:repeat(7,minmax(0,1fr))}.xl\:grid-cols-8{grid-template-columns:repeat(8,minmax(0,1fr))}.xl\:grid-cols-9{grid-template-columns:repeat(9,minmax(0,1fr))}.xl\:grid-cols-10{grid-template-columns:repeat(10,minmax(0,1fr))}.xl\:grid-cols-11{grid-template-columns:repeat(11,minmax(0,1fr))}.xl\:grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr))}.xl\:flex-col{flex-direction:column}.xl\:flex-col-reverse{flex-direction:column-reverse}.xl\:flex-row{flex-direction:row}.xl\:flex-row-reverse{flex-direction:row-reverse}.xl\:flex-nowrap{flex-wrap:nowrap}.xl\:flex-wrap{flex-wrap:wrap}.xl\:items-baseline{align-items:baseline}.xl\:items-center{align-items:center}.xl\:items-end{align-items:flex-end}.xl\:items-start{align-items:flex-start}.xl\:items-stretch{align-items:stretch}.xl\:justify-around{justify-content:space-around}.xl\:justify-between{justify-content:space-between}.xl\:justify-center{justify-content:center}.xl\:justify-end{justify-content:flex-end}.xl\:justify-evenly{justify-content:space-evenly}.xl\:justify-normal{justify-content:normal}.xl\:justify-start{justify-content:flex-start}.xl\:justify-stretch{justify-content:stretch}.xl\:btn-2xl{--t-btn-padding-x:1rem;--t-btn-padding-y:.625rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.625rem}.xl\:btn-2xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.xl\:btn-3xl{--t-btn-padding-x:1.25rem;--t-btn-padding-y:.875rem;border-radius:.5rem;gap:.5rem;font-size:1rem;line-height:1.625rem}.xl\:btn-3xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.xl\:btn-xl{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.375rem}.xl\:btn-xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.xl\:btn-lg{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;line-height:1.125rem}.xl\:btn-lg.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.xl\:gap-1{gap:calc(var(--spacing)*1)}.xl\:gap-2{gap:calc(var(--spacing)*2)}.xl\:gap-2xl{gap:var(--spacing-2xl)}.xl\:gap-2xs{gap:var(--spacing-2xs)}.xl\:gap-3{gap:calc(var(--spacing)*3)}.xl\:gap-3xl{gap:var(--spacing-3xl)}.xl\:gap-3xs{gap:var(--spacing-3xs)}.xl\:gap-4{gap:calc(var(--spacing)*4)}.xl\:gap-lg{gap:var(--spacing-lg)}.xl\:gap-md{gap:var(--spacing-md)}.xl\:gap-sm{gap:var(--spacing-sm)}.xl\:gap-xl{gap:var(--spacing-xl)}.xl\:gap-xs{gap:var(--spacing-xs)}.xl\:self-auto{align-self:auto}.xl\:self-baseline{align-self:baseline}.xl\:self-center{align-self:center}.xl\:self-end{align-self:flex-end}.xl\:self-start{align-self:flex-start}.xl\:self-stretch{align-self:stretch}.xl\:truncate{text-overflow:ellipsis;white-space:nowrap;overflow:hidden}.xl\:overflow-auto{overflow:auto}.xl\:overflow-clip{overflow:clip}.xl\:overflow-hidden{overflow:hidden}.xl\:overflow-scroll{overflow:scroll}.xl\:overflow-visible{overflow:visible}.xl\:rounded-2xl{border-radius:var(--radius-2xl)}.xl\:rounded-3xl{border-radius:var(--radius-3xl)}.xl\:rounded-4xl{border-radius:var(--radius-4xl)}.xl\:rounded-full{border-radius:3.40282e38px}.xl\:rounded-lg{border-radius:var(--radius-lg)}.xl\:rounded-md{border-radius:var(--radius-md)}.xl\:rounded-sm{border-radius:var(--radius-sm)}.xl\:rounded-xl{border-radius:var(--radius-xl)}.xl\:rounded-xs{border-radius:var(--radius-xs)}.xl\:p-1{padding:calc(var(--spacing)*1)}.xl\:p-2{padding:calc(var(--spacing)*2)}.xl\:p-2xl{padding:var(--spacing-2xl)}.xl\:p-2xs{padding:var(--spacing-2xs)}.xl\:p-3{padding:calc(var(--spacing)*3)}.xl\:p-3xl{padding:var(--spacing-3xl)}.xl\:p-3xs{padding:var(--spacing-3xs)}.xl\:p-4{padding:calc(var(--spacing)*4)}.xl\:p-lg{padding:var(--spacing-lg)}.xl\:p-md{padding:var(--spacing-md)}.xl\:p-sm{padding:var(--spacing-sm)}.xl\:p-xl{padding:var(--spacing-xl)}.xl\:p-xs{padding:var(--spacing-xs)}.xl\:px-1{padding-inline:calc(var(--spacing)*1)}.xl\:px-2{padding-inline:calc(var(--spacing)*2)}.xl\:px-2xl{padding-inline:var(--spacing-2xl)}.xl\:px-2xs{padding-inline:var(--spacing-2xs)}.xl\:px-3{padding-inline:calc(var(--spacing)*3)}.xl\:px-3xl{padding-inline:var(--spacing-3xl)}.xl\:px-3xs{padding-inline:var(--spacing-3xs)}.xl\:px-4{padding-inline:calc(var(--spacing)*4)}.xl\:px-lg{padding-inline:var(--spacing-lg)}.xl\:px-md{padding-inline:var(--spacing-md)}.xl\:px-sm{padding-inline:var(--spacing-sm)}.xl\:px-xl{padding-inline:var(--spacing-xl)}.xl\:px-xs{padding-inline:var(--spacing-xs)}.xl\:py-1{padding-block:calc(var(--spacing)*1)}.xl\:py-2{padding-block:calc(var(--spacing)*2)}.xl\:py-2xl{padding-block:var(--spacing-2xl)}.xl\:py-2xs{padding-block:var(--spacing-2xs)}.xl\:py-3{padding-block:calc(var(--spacing)*3)}.xl\:py-3xl{padding-block:var(--spacing-3xl)}.xl\:py-3xs{padding-block:var(--spacing-3xs)}.xl\:py-4{padding-block:calc(var(--spacing)*4)}.xl\:py-lg{padding-block:var(--spacing-lg)}.xl\:py-md{padding-block:var(--spacing-md)}.xl\:py-sm{padding-block:var(--spacing-sm)}.xl\:py-xl{padding-block:var(--spacing-xl)}.xl\:py-xs{padding-block:var(--spacing-xs)}.xl\:ps-1{padding-inline-start:calc(var(--spacing)*1)}.xl\:ps-2{padding-inline-start:calc(var(--spacing)*2)}.xl\:ps-2xl{padding-inline-start:var(--spacing-2xl)}.xl\:ps-2xs{padding-inline-start:var(--spacing-2xs)}.xl\:ps-3{padding-inline-start:calc(var(--spacing)*3)}.xl\:ps-3xl{padding-inline-start:var(--spacing-3xl)}.xl\:ps-3xs{padding-inline-start:var(--spacing-3xs)}.xl\:ps-4{padding-inline-start:calc(var(--spacing)*4)}.xl\:ps-lg{padding-inline-start:var(--spacing-lg)}.xl\:ps-md{padding-inline-start:var(--spacing-md)}.xl\:ps-sm{padding-inline-start:var(--spacing-sm)}.xl\:ps-xl{padding-inline-start:var(--spacing-xl)}.xl\:ps-xs{padding-inline-start:var(--spacing-xs)}.xl\:pe-1{padding-inline-end:calc(var(--spacing)*1)}.xl\:pe-2{padding-inline-end:calc(var(--spacing)*2)}.xl\:pe-2xl{padding-inline-end:var(--spacing-2xl)}.xl\:pe-2xs{padding-inline-end:var(--spacing-2xs)}.xl\:pe-3{padding-inline-end:calc(var(--spacing)*3)}.xl\:pe-3xl{padding-inline-end:var(--spacing-3xl)}.xl\:pe-3xs{padding-inline-end:var(--spacing-3xs)}.xl\:pe-4{padding-inline-end:calc(var(--spacing)*4)}.xl\:pe-lg{padding-inline-end:var(--spacing-lg)}.xl\:pe-md{padding-inline-end:var(--spacing-md)}.xl\:pe-sm{padding-inline-end:var(--spacing-sm)}.xl\:pe-xl{padding-inline-end:var(--spacing-xl)}.xl\:pe-xs{padding-inline-end:var(--spacing-xs)}.xl\:pt-1{padding-top:calc(var(--spacing)*1)}.xl\:pt-2{padding-top:calc(var(--spacing)*2)}.xl\:pt-2xl{padding-top:var(--spacing-2xl)}.xl\:pt-2xs{padding-top:var(--spacing-2xs)}.xl\:pt-3{padding-top:calc(var(--spacing)*3)}.xl\:pt-3xl{padding-top:var(--spacing-3xl)}.xl\:pt-3xs{padding-top:var(--spacing-3xs)}.xl\:pt-4{padding-top:calc(var(--spacing)*4)}.xl\:pt-lg{padding-top:var(--spacing-lg)}.xl\:pt-md{padding-top:var(--spacing-md)}.xl\:pt-sm{padding-top:var(--spacing-sm)}.xl\:pt-xl{padding-top:var(--spacing-xl)}.xl\:pt-xs{padding-top:var(--spacing-xs)}.xl\:pb-1{padding-bottom:calc(var(--spacing)*1)}.xl\:pb-2{padding-bottom:calc(var(--spacing)*2)}.xl\:pb-2xl{padding-bottom:var(--spacing-2xl)}.xl\:pb-2xs{padding-bottom:var(--spacing-2xs)}.xl\:pb-3{padding-bottom:calc(var(--spacing)*3)}.xl\:pb-3xl{padding-bottom:var(--spacing-3xl)}.xl\:pb-3xs{padding-bottom:var(--spacing-3xs)}.xl\:pb-4{padding-bottom:calc(var(--spacing)*4)}.xl\:pb-lg{padding-bottom:var(--spacing-lg)}.xl\:pb-md{padding-bottom:var(--spacing-md)}.xl\:pb-sm{padding-bottom:var(--spacing-sm)}.xl\:pb-xl{padding-bottom:var(--spacing-xl)}.xl\:pb-xs{padding-bottom:var(--spacing-xs)}.xl\:text-center{text-align:center}.xl\:text-end{text-align:end}.xl\:text-justify{text-align:justify}.xl\:text-start{text-align:start}.xl\:btn-xs{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;font-size:.75rem;line-height:.875rem}.xl\:btn-xs.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.xl\:text-2xl{font-size:var(--text-2xl);line-height:var(--tw-leading,var(--text-2xl--line-height))}.xl\:text-3xl{font-size:var(--text-3xl);line-height:var(--tw-leading,var(--text-3xl--line-height))}.xl\:text-4xl{font-size:var(--text-4xl);line-height:var(--tw-leading,var(--text-4xl--line-height))}.xl\:text-base{font-size:var(--text-base);line-height:var(--tw-leading,var(--text-base--line-height))}.xl\:text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.xl\:text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.xl\:text-xl{font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height))}.xl\:text-xs{font-size:var(--text-xs);line-height:var(--tw-leading,var(--text-xs--line-height))}.xl\:text-2xs{font-size:var(--text-2xs)}.xl\:btn-sm{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;line-height:1.125rem}.xl\:btn-sm.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.xl\:leading-2xl{--tw-leading:var(--spacing-2xl);line-height:var(--spacing-2xl)}.xl\:leading-3xl{--tw-leading:var(--spacing-3xl);line-height:var(--spacing-3xl)}.xl\:leading-lg{--tw-leading:var(--spacing-lg);line-height:var(--spacing-lg)}.xl\:leading-sm{--tw-leading:var(--spacing-sm);line-height:var(--spacing-sm)}.xl\:leading-xl{--tw-leading:var(--spacing-xl);line-height:var(--spacing-xl)}.xl\:leading-xs{--tw-leading:var(--spacing-xs);line-height:var(--spacing-xs)}.xl\:text-clip{text-overflow:clip}.xl\:text-ellipsis{text-overflow:ellipsis}.xl\:italic{font-style:italic}}@media (min-width:90rem){.\32xl\:absolute{position:absolute}.\32xl\:fixed{position:fixed}.\32xl\:relative{position:relative}.\32xl\:static{position:static}.\32xl\:sticky{position:sticky}.\32xl\:col-span-1{grid-column:span 1/span 1}.\32xl\:col-span-2{grid-column:span 2/span 2}.\32xl\:col-span-3{grid-column:span 3/span 3}.\32xl\:col-span-4{grid-column:span 4/span 4}.\32xl\:col-span-5{grid-column:span 5/span 5}.\32xl\:col-span-6{grid-column:span 6/span 6}.\32xl\:col-span-7{grid-column:span 7/span 7}.\32xl\:col-span-8{grid-column:span 8/span 8}.\32xl\:col-span-9{grid-column:span 9/span 9}.\32xl\:col-span-10{grid-column:span 10/span 10}.\32xl\:col-span-11{grid-column:span 11/span 11}.\32xl\:col-span-12{grid-column:span 12/span 12}.\32xl\:m-1{margin:calc(var(--spacing)*1)}.\32xl\:m-2{margin:calc(var(--spacing)*2)}.\32xl\:m-2xl{margin:var(--spacing-2xl)}.\32xl\:m-2xs{margin:var(--spacing-2xs)}.\32xl\:m-3{margin:calc(var(--spacing)*3)}.\32xl\:m-3xl{margin:var(--spacing-3xl)}.\32xl\:m-3xs{margin:var(--spacing-3xs)}.\32xl\:m-4{margin:calc(var(--spacing)*4)}.\32xl\:m-auto{margin:auto}.\32xl\:m-lg{margin:var(--spacing-lg)}.\32xl\:m-md{margin:var(--spacing-md)}.\32xl\:m-sm{margin:var(--spacing-sm)}.\32xl\:m-xl{margin:var(--spacing-xl)}.\32xl\:m-xs{margin:var(--spacing-xs)}.\32xl\:mx-1{margin-inline:calc(var(--spacing)*1)}.\32xl\:mx-2{margin-inline:calc(var(--spacing)*2)}.\32xl\:mx-2xl{margin-inline:var(--spacing-2xl)}.\32xl\:mx-2xs{margin-inline:var(--spacing-2xs)}.\32xl\:mx-3{margin-inline:calc(var(--spacing)*3)}.\32xl\:mx-3xl{margin-inline:var(--spacing-3xl)}.\32xl\:mx-3xs{margin-inline:var(--spacing-3xs)}.\32xl\:mx-4{margin-inline:calc(var(--spacing)*4)}.\32xl\:mx-auto{margin-inline:auto}.\32xl\:mx-lg{margin-inline:var(--spacing-lg)}.\32xl\:mx-md{margin-inline:var(--spacing-md)}.\32xl\:mx-sm{margin-inline:var(--spacing-sm)}.\32xl\:mx-xl{margin-inline:var(--spacing-xl)}.\32xl\:mx-xs{margin-inline:var(--spacing-xs)}.\32xl\:my-1{margin-block:calc(var(--spacing)*1)}.\32xl\:my-2{margin-block:calc(var(--spacing)*2)}.\32xl\:my-2xl{margin-block:var(--spacing-2xl)}.\32xl\:my-2xs{margin-block:var(--spacing-2xs)}.\32xl\:my-3{margin-block:calc(var(--spacing)*3)}.\32xl\:my-3xl{margin-block:var(--spacing-3xl)}.\32xl\:my-3xs{margin-block:var(--spacing-3xs)}.\32xl\:my-4{margin-block:calc(var(--spacing)*4)}.\32xl\:my-auto{margin-block:auto}.\32xl\:my-lg{margin-block:var(--spacing-lg)}.\32xl\:my-md{margin-block:var(--spacing-md)}.\32xl\:my-sm{margin-block:var(--spacing-sm)}.\32xl\:my-xl{margin-block:var(--spacing-xl)}.\32xl\:my-xs{margin-block:var(--spacing-xs)}.\32xl\:ms-1{margin-inline-start:calc(var(--spacing)*1)}.\32xl\:ms-2{margin-inline-start:calc(var(--spacing)*2)}.\32xl\:ms-2xl{margin-inline-start:var(--spacing-2xl)}.\32xl\:ms-2xs{margin-inline-start:var(--spacing-2xs)}.\32xl\:ms-3{margin-inline-start:calc(var(--spacing)*3)}.\32xl\:ms-3xl{margin-inline-start:var(--spacing-3xl)}.\32xl\:ms-3xs{margin-inline-start:var(--spacing-3xs)}.\32xl\:ms-4{margin-inline-start:calc(var(--spacing)*4)}.\32xl\:ms-auto{margin-inline-start:auto}.\32xl\:ms-lg{margin-inline-start:var(--spacing-lg)}.\32xl\:ms-md{margin-inline-start:var(--spacing-md)}.\32xl\:ms-sm{margin-inline-start:var(--spacing-sm)}.\32xl\:ms-xl{margin-inline-start:var(--spacing-xl)}.\32xl\:ms-xs{margin-inline-start:var(--spacing-xs)}.\32xl\:me-1{margin-inline-end:calc(var(--spacing)*1)}.\32xl\:me-2{margin-inline-end:calc(var(--spacing)*2)}.\32xl\:me-2xl{margin-inline-end:var(--spacing-2xl)}.\32xl\:me-2xs{margin-inline-end:var(--spacing-2xs)}.\32xl\:me-3{margin-inline-end:calc(var(--spacing)*3)}.\32xl\:me-3xl{margin-inline-end:var(--spacing-3xl)}.\32xl\:me-3xs{margin-inline-end:var(--spacing-3xs)}.\32xl\:me-4{margin-inline-end:calc(var(--spacing)*4)}.\32xl\:me-auto{margin-inline-end:auto}.\32xl\:me-lg{margin-inline-end:var(--spacing-lg)}.\32xl\:me-md{margin-inline-end:var(--spacing-md)}.\32xl\:me-sm{margin-inline-end:var(--spacing-sm)}.\32xl\:me-xl{margin-inline-end:var(--spacing-xl)}.\32xl\:me-xs{margin-inline-end:var(--spacing-xs)}.\32xl\:mt-1{margin-top:calc(var(--spacing)*1)}.\32xl\:mt-2{margin-top:calc(var(--spacing)*2)}.\32xl\:mt-2xl{margin-top:var(--spacing-2xl)}.\32xl\:mt-2xs{margin-top:var(--spacing-2xs)}.\32xl\:mt-3{margin-top:calc(var(--spacing)*3)}.\32xl\:mt-3xl{margin-top:var(--spacing-3xl)}.\32xl\:mt-3xs{margin-top:var(--spacing-3xs)}.\32xl\:mt-4{margin-top:calc(var(--spacing)*4)}.\32xl\:mt-auto{margin-top:auto}.\32xl\:mt-lg{margin-top:var(--spacing-lg)}.\32xl\:mt-md{margin-top:var(--spacing-md)}.\32xl\:mt-sm{margin-top:var(--spacing-sm)}.\32xl\:mt-xl{margin-top:var(--spacing-xl)}.\32xl\:mt-xs{margin-top:var(--spacing-xs)}.\32xl\:mb-1{margin-bottom:calc(var(--spacing)*1)}.\32xl\:mb-2{margin-bottom:calc(var(--spacing)*2)}.\32xl\:mb-2xl{margin-bottom:var(--spacing-2xl)}.\32xl\:mb-2xs{margin-bottom:var(--spacing-2xs)}.\32xl\:mb-3{margin-bottom:calc(var(--spacing)*3)}.\32xl\:mb-3xl{margin-bottom:var(--spacing-3xl)}.\32xl\:mb-3xs{margin-bottom:var(--spacing-3xs)}.\32xl\:mb-4{margin-bottom:calc(var(--spacing)*4)}.\32xl\:mb-auto{margin-bottom:auto}.\32xl\:mb-lg{margin-bottom:var(--spacing-lg)}.\32xl\:mb-md{margin-bottom:var(--spacing-md)}.\32xl\:mb-sm{margin-bottom:var(--spacing-sm)}.\32xl\:mb-xl{margin-bottom:var(--spacing-xl)}.\32xl\:mb-xs{margin-bottom:var(--spacing-xs)}.\32xl\:block{display:block}.\32xl\:flex{display:flex}.\32xl\:grid{display:grid}.\32xl\:hidden{display:none}.\32xl\:hidden\!{display:none!important}.\32xl\:inline{display:inline}.\32xl\:inline-block{display:inline-block}.\32xl\:inline-flex{display:inline-flex}.\32xl\:h-auto{height:auto}.\32xl\:h-dvh{height:100dvh}.\32xl\:h-full{height:100%}.\32xl\:h-screen{height:100vh}.\32xl\:w-auto{width:auto}.\32xl\:w-dvh{width:100dvh}.\32xl\:w-full{width:100%}.\32xl\:w-screen{width:100vw}.\32xl\:flex-auto{flex:auto}.\32xl\:flex-initial{flex:0 auto}.\32xl\:flex-none{flex:none}.\32xl\:grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.\32xl\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.\32xl\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}.\32xl\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}.\32xl\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}.\32xl\:grid-cols-6{grid-template-columns:repeat(6,minmax(0,1fr))}.\32xl\:grid-cols-7{grid-template-columns:repeat(7,minmax(0,1fr))}.\32xl\:grid-cols-8{grid-template-columns:repeat(8,minmax(0,1fr))}.\32xl\:grid-cols-9{grid-template-columns:repeat(9,minmax(0,1fr))}.\32xl\:grid-cols-10{grid-template-columns:repeat(10,minmax(0,1fr))}.\32xl\:grid-cols-11{grid-template-columns:repeat(11,minmax(0,1fr))}.\32xl\:grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr))}.\32xl\:flex-col{flex-direction:column}.\32xl\:flex-col-reverse{flex-direction:column-reverse}.\32xl\:flex-row{flex-direction:row}.\32xl\:flex-row-reverse{flex-direction:row-reverse}.\32xl\:flex-nowrap{flex-wrap:nowrap}.\32xl\:flex-wrap{flex-wrap:wrap}.\32xl\:items-baseline{align-items:baseline}.\32xl\:items-center{align-items:center}.\32xl\:items-end{align-items:flex-end}.\32xl\:items-start{align-items:flex-start}.\32xl\:items-stretch{align-items:stretch}.\32xl\:justify-around{justify-content:space-around}.\32xl\:justify-between{justify-content:space-between}.\32xl\:justify-center{justify-content:center}.\32xl\:justify-end{justify-content:flex-end}.\32xl\:justify-evenly{justify-content:space-evenly}.\32xl\:justify-normal{justify-content:normal}.\32xl\:justify-start{justify-content:flex-start}.\32xl\:justify-stretch{justify-content:stretch}.\32xl\:btn-2xl{--t-btn-padding-x:1rem;--t-btn-padding-y:.625rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.625rem}.\32xl\:btn-2xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.\32xl\:btn-3xl{--t-btn-padding-x:1.25rem;--t-btn-padding-y:.875rem;border-radius:.5rem;gap:.5rem;font-size:1rem;line-height:1.625rem}.\32xl\:btn-3xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.\32xl\:btn-xl{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;font-size:.875rem;line-height:1.375rem}.\32xl\:btn-xl.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.\32xl\:btn-lg{--t-btn-padding-x:.75rem;--t-btn-padding-y:.5rem;border-radius:.5rem;gap:.5rem;line-height:1.125rem}.\32xl\:btn-lg.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.\32xl\:gap-1{gap:calc(var(--spacing)*1)}.\32xl\:gap-2{gap:calc(var(--spacing)*2)}.\32xl\:gap-2xl{gap:var(--spacing-2xl)}.\32xl\:gap-2xs{gap:var(--spacing-2xs)}.\32xl\:gap-3{gap:calc(var(--spacing)*3)}.\32xl\:gap-3xl{gap:var(--spacing-3xl)}.\32xl\:gap-3xs{gap:var(--spacing-3xs)}.\32xl\:gap-4{gap:calc(var(--spacing)*4)}.\32xl\:gap-lg{gap:var(--spacing-lg)}.\32xl\:gap-md{gap:var(--spacing-md)}.\32xl\:gap-sm{gap:var(--spacing-sm)}.\32xl\:gap-xl{gap:var(--spacing-xl)}.\32xl\:gap-xs{gap:var(--spacing-xs)}.\32xl\:self-auto{align-self:auto}.\32xl\:self-baseline{align-self:baseline}.\32xl\:self-center{align-self:center}.\32xl\:self-end{align-self:flex-end}.\32xl\:self-start{align-self:flex-start}.\32xl\:self-stretch{align-self:stretch}.\32xl\:truncate{text-overflow:ellipsis;white-space:nowrap;overflow:hidden}.\32xl\:overflow-auto{overflow:auto}.\32xl\:overflow-clip{overflow:clip}.\32xl\:overflow-hidden{overflow:hidden}.\32xl\:overflow-scroll{overflow:scroll}.\32xl\:overflow-visible{overflow:visible}.\32xl\:rounded-2xl{border-radius:var(--radius-2xl)}.\32xl\:rounded-3xl{border-radius:var(--radius-3xl)}.\32xl\:rounded-4xl{border-radius:var(--radius-4xl)}.\32xl\:rounded-full{border-radius:3.40282e38px}.\32xl\:rounded-lg{border-radius:var(--radius-lg)}.\32xl\:rounded-md{border-radius:var(--radius-md)}.\32xl\:rounded-sm{border-radius:var(--radius-sm)}.\32xl\:rounded-xl{border-radius:var(--radius-xl)}.\32xl\:rounded-xs{border-radius:var(--radius-xs)}.\32xl\:p-1{padding:calc(var(--spacing)*1)}.\32xl\:p-2{padding:calc(var(--spacing)*2)}.\32xl\:p-2xl{padding:var(--spacing-2xl)}.\32xl\:p-2xs{padding:var(--spacing-2xs)}.\32xl\:p-3{padding:calc(var(--spacing)*3)}.\32xl\:p-3xl{padding:var(--spacing-3xl)}.\32xl\:p-3xs{padding:var(--spacing-3xs)}.\32xl\:p-4{padding:calc(var(--spacing)*4)}.\32xl\:p-lg{padding:var(--spacing-lg)}.\32xl\:p-md{padding:var(--spacing-md)}.\32xl\:p-sm{padding:var(--spacing-sm)}.\32xl\:p-xl{padding:var(--spacing-xl)}.\32xl\:p-xs{padding:var(--spacing-xs)}.\32xl\:px-1{padding-inline:calc(var(--spacing)*1)}.\32xl\:px-2{padding-inline:calc(var(--spacing)*2)}.\32xl\:px-2xl{padding-inline:var(--spacing-2xl)}.\32xl\:px-2xs{padding-inline:var(--spacing-2xs)}.\32xl\:px-3{padding-inline:calc(var(--spacing)*3)}.\32xl\:px-3xl{padding-inline:var(--spacing-3xl)}.\32xl\:px-3xs{padding-inline:var(--spacing-3xs)}.\32xl\:px-4{padding-inline:calc(var(--spacing)*4)}.\32xl\:px-lg{padding-inline:var(--spacing-lg)}.\32xl\:px-md{padding-inline:var(--spacing-md)}.\32xl\:px-sm{padding-inline:var(--spacing-sm)}.\32xl\:px-xl{padding-inline:var(--spacing-xl)}.\32xl\:px-xs{padding-inline:var(--spacing-xs)}.\32xl\:py-1{padding-block:calc(var(--spacing)*1)}.\32xl\:py-2{padding-block:calc(var(--spacing)*2)}.\32xl\:py-2xl{padding-block:var(--spacing-2xl)}.\32xl\:py-2xs{padding-block:var(--spacing-2xs)}.\32xl\:py-3{padding-block:calc(var(--spacing)*3)}.\32xl\:py-3xl{padding-block:var(--spacing-3xl)}.\32xl\:py-3xs{padding-block:var(--spacing-3xs)}.\32xl\:py-4{padding-block:calc(var(--spacing)*4)}.\32xl\:py-lg{padding-block:var(--spacing-lg)}.\32xl\:py-md{padding-block:var(--spacing-md)}.\32xl\:py-sm{padding-block:var(--spacing-sm)}.\32xl\:py-xl{padding-block:var(--spacing-xl)}.\32xl\:py-xs{padding-block:var(--spacing-xs)}.\32xl\:ps-1{padding-inline-start:calc(var(--spacing)*1)}.\32xl\:ps-2{padding-inline-start:calc(var(--spacing)*2)}.\32xl\:ps-2xl{padding-inline-start:var(--spacing-2xl)}.\32xl\:ps-2xs{padding-inline-start:var(--spacing-2xs)}.\32xl\:ps-3{padding-inline-start:calc(var(--spacing)*3)}.\32xl\:ps-3xl{padding-inline-start:var(--spacing-3xl)}.\32xl\:ps-3xs{padding-inline-start:var(--spacing-3xs)}.\32xl\:ps-4{padding-inline-start:calc(var(--spacing)*4)}.\32xl\:ps-lg{padding-inline-start:var(--spacing-lg)}.\32xl\:ps-md{padding-inline-start:var(--spacing-md)}.\32xl\:ps-sm{padding-inline-start:var(--spacing-sm)}.\32xl\:ps-xl{padding-inline-start:var(--spacing-xl)}.\32xl\:ps-xs{padding-inline-start:var(--spacing-xs)}.\32xl\:pe-1{padding-inline-end:calc(var(--spacing)*1)}.\32xl\:pe-2{padding-inline-end:calc(var(--spacing)*2)}.\32xl\:pe-2xl{padding-inline-end:var(--spacing-2xl)}.\32xl\:pe-2xs{padding-inline-end:var(--spacing-2xs)}.\32xl\:pe-3{padding-inline-end:calc(var(--spacing)*3)}.\32xl\:pe-3xl{padding-inline-end:var(--spacing-3xl)}.\32xl\:pe-3xs{padding-inline-end:var(--spacing-3xs)}.\32xl\:pe-4{padding-inline-end:calc(var(--spacing)*4)}.\32xl\:pe-lg{padding-inline-end:var(--spacing-lg)}.\32xl\:pe-md{padding-inline-end:var(--spacing-md)}.\32xl\:pe-sm{padding-inline-end:var(--spacing-sm)}.\32xl\:pe-xl{padding-inline-end:var(--spacing-xl)}.\32xl\:pe-xs{padding-inline-end:var(--spacing-xs)}.\32xl\:pt-1{padding-top:calc(var(--spacing)*1)}.\32xl\:pt-2{padding-top:calc(var(--spacing)*2)}.\32xl\:pt-2xl{padding-top:var(--spacing-2xl)}.\32xl\:pt-2xs{padding-top:var(--spacing-2xs)}.\32xl\:pt-3{padding-top:calc(var(--spacing)*3)}.\32xl\:pt-3xl{padding-top:var(--spacing-3xl)}.\32xl\:pt-3xs{padding-top:var(--spacing-3xs)}.\32xl\:pt-4{padding-top:calc(var(--spacing)*4)}.\32xl\:pt-lg{padding-top:var(--spacing-lg)}.\32xl\:pt-md{padding-top:var(--spacing-md)}.\32xl\:pt-sm{padding-top:var(--spacing-sm)}.\32xl\:pt-xl{padding-top:var(--spacing-xl)}.\32xl\:pt-xs{padding-top:var(--spacing-xs)}.\32xl\:pb-1{padding-bottom:calc(var(--spacing)*1)}.\32xl\:pb-2{padding-bottom:calc(var(--spacing)*2)}.\32xl\:pb-2xl{padding-bottom:var(--spacing-2xl)}.\32xl\:pb-2xs{padding-bottom:var(--spacing-2xs)}.\32xl\:pb-3{padding-bottom:calc(var(--spacing)*3)}.\32xl\:pb-3xl{padding-bottom:var(--spacing-3xl)}.\32xl\:pb-3xs{padding-bottom:var(--spacing-3xs)}.\32xl\:pb-4{padding-bottom:calc(var(--spacing)*4)}.\32xl\:pb-lg{padding-bottom:var(--spacing-lg)}.\32xl\:pb-md{padding-bottom:var(--spacing-md)}.\32xl\:pb-sm{padding-bottom:var(--spacing-sm)}.\32xl\:pb-xl{padding-bottom:var(--spacing-xl)}.\32xl\:pb-xs{padding-bottom:var(--spacing-xs)}.\32xl\:text-center{text-align:center}.\32xl\:text-end{text-align:end}.\32xl\:text-justify{text-align:justify}.\32xl\:text-start{text-align:start}.\32xl\:btn-xs{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;font-size:.75rem;line-height:.875rem}.\32xl\:btn-xs.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.\32xl\:text-2xl{font-size:var(--text-2xl);line-height:var(--tw-leading,var(--text-2xl--line-height))}.\32xl\:text-3xl{font-size:var(--text-3xl);line-height:var(--tw-leading,var(--text-3xl--line-height))}.\32xl\:text-4xl{font-size:var(--text-4xl);line-height:var(--tw-leading,var(--text-4xl--line-height))}.\32xl\:text-base{font-size:var(--text-base);line-height:var(--tw-leading,var(--text-base--line-height))}.\32xl\:text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.\32xl\:text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.\32xl\:text-xl{font-size:var(--text-xl);line-height:var(--tw-leading,var(--text-xl--line-height))}.\32xl\:text-xs{font-size:var(--text-xs);line-height:var(--tw-leading,var(--text-xs--line-height))}.\32xl\:text-2xs{font-size:var(--text-2xs)}.\32xl\:btn-sm{--t-btn-padding-x:.5rem;--t-btn-padding-y:.25rem;line-height:1.125rem}.\32xl\:btn-sm.icon{--t-btn-padding-x:var(--t-btn-padding-y)}.\32xl\:leading-2xl{--tw-leading:var(--spacing-2xl);line-height:var(--spacing-2xl)}.\32xl\:leading-3xl{--tw-leading:var(--spacing-3xl);line-height:var(--spacing-3xl)}.\32xl\:leading-lg{--tw-leading:var(--spacing-lg);line-height:var(--spacing-lg)}.\32xl\:leading-sm{--tw-leading:var(--spacing-sm);line-height:var(--spacing-sm)}.\32xl\:leading-xl{--tw-leading:var(--spacing-xl);line-height:var(--spacing-xl)}.\32xl\:leading-xs{--tw-leading:var(--spacing-xs);line-height:var(--spacing-xs)}.\32xl\:text-clip{text-overflow:clip}.\32xl\:text-ellipsis{text-overflow:ellipsis}.\32xl\:italic{font-style:italic}}}@layer theme;@property --tw-border-style{syntax:"*";inherits:false;initial-value:solid}@property --tw-font-weight{syntax:"*";inherits:false}@property --tw-outline-style{syntax:"*";inherits:false;initial-value:solid}@property --tw-ease{syntax:"*";inherits:false}@property --tw-leading{syntax:"*";inherits:false}@property --tw-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-shadow-color{syntax:"*";inherits:false}@property --tw-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-inset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-shadow-color{syntax:"*";inherits:false}@property --tw-inset-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-ring-color{syntax:"*";inherits:false}@property --tw-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-ring-color{syntax:"*";inherits:false}@property --tw-inset-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-ring-inset{syntax:"*";inherits:false}@property --tw-ring-offset-width{syntax:"<length>";inherits:false;initial-value:0}@property --tw-ring-offset-color{syntax:"*";inherits:false;initial-value:#fff}@property --tw-ring-offset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-rotate-x{syntax:"*";inherits:false}@property --tw-rotate-y{syntax:"*";inherits:false}@property --tw-rotate-z{syntax:"*";inherits:false}@property --tw-skew-x{syntax:"*";inherits:false}@property --tw-skew-y{syntax:"*";inherits:false}@keyframes spin{to{transform:rotate(360deg)}}

</style>
<style>
@layer base{:root{--website-max-width: unset;--container-padding: 16px;--product--left--width: 680px;--product--left--max--width: 880px;--product--left--height: 440px;--product--left--max--height: 570px;--product--right--width: 300px;--product--right--max--width: 396px;--header-height--mobile: 104px;--header-height: 56px;--t-w-sidebar: 320px;--t-w-sidebar-mini: 0px}:root .signedin{--product--left--width: 600px}@media screen and (min-width: 64rem){:root{--container-padding: 48px;--t-w-sidebar: 350px}body.signedin{--t-w-sidebar-mini: 64px}}@media (min-width: 100rem){:root{--t-w-sidebar: 450px}}#root,.body-container{isolation:isolate}.container-fluid{padding-inline:1rem}*{font-family:var(--default-font-family, Inter, sans-serif);box-sizing:border-box;-webkit-user-select:none;user-select:none}@font-face{font-family:Inter;font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2JL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0460-052F,U+1C80-1C8A,U+20B4,U+2DE0-2DFF,U+A640-A69F,U+FE2E-FE2F}@font-face{font-family:Inter;font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa0ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}@font-face{font-family:Inter;font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+1F00-1FFF}@font-face{font-family:Inter;font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0370-0377,U+037A-037F,U+0384-038A,U+038C,U+038E-03A1,U+03A3-03FF}@font-face{font-family:Inter;font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB}@font-face{font-family:Inter;font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa25L7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}@font-face{font-family:Inter;font-style:normal;font-weight:300;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7W0Q5nw.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}@font-face{font-family:Inter;font-style:normal;font-weight:400;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2JL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0460-052F,U+1C80-1C8A,U+20B4,U+2DE0-2DFF,U+A640-A69F,U+FE2E-FE2F}@font-face{font-family:Inter;font-style:normal;font-weight:400;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa0ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}@font-face{font-family:Inter;font-style:normal;font-weight:400;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+1F00-1FFF}@font-face{font-family:Inter;font-style:normal;font-weight:400;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0370-0377,U+037A-037F,U+0384-038A,U+038C,U+038E-03A1,U+03A3-03FF}@font-face{font-family:Inter;font-style:normal;font-weight:400;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB}@font-face{font-family:Inter;font-style:normal;font-weight:400;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa25L7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}@font-face{font-family:Inter;font-style:normal;font-weight:400;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7W0Q5nw.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}@font-face{font-family:Inter;font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2JL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0460-052F,U+1C80-1C8A,U+20B4,U+2DE0-2DFF,U+A640-A69F,U+FE2E-FE2F}@font-face{font-family:Inter;font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa0ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}@font-face{font-family:Inter;font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+1F00-1FFF}@font-face{font-family:Inter;font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0370-0377,U+037A-037F,U+0384-038A,U+038C,U+038E-03A1,U+03A3-03FF}@font-face{font-family:Inter;font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB}@font-face{font-family:Inter;font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa25L7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}@font-face{font-family:Inter;font-style:normal;font-weight:500;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7W0Q5nw.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}@font-face{font-family:Inter;font-style:normal;font-weight:600;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2JL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0460-052F,U+1C80-1C8A,U+20B4,U+2DE0-2DFF,U+A640-A69F,U+FE2E-FE2F}@font-face{font-family:Inter;font-style:normal;font-weight:600;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa0ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}@font-face{font-family:Inter;font-style:normal;font-weight:600;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+1F00-1FFF}@font-face{font-family:Inter;font-style:normal;font-weight:600;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0370-0377,U+037A-037F,U+0384-038A,U+038C,U+038E-03A1,U+03A3-03FF}@font-face{font-family:Inter;font-style:normal;font-weight:600;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB}@font-face{font-family:Inter;font-style:normal;font-weight:600;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa25L7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}@font-face{font-family:Inter;font-style:normal;font-weight:600;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7W0Q5nw.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}@font-face{font-family:Inter;font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2JL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0460-052F,U+1C80-1C8A,U+20B4,U+2DE0-2DFF,U+A640-A69F,U+FE2E-FE2F}@font-face{font-family:Inter;font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa0ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}@font-face{font-family:Inter;font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+1F00-1FFF}@font-face{font-family:Inter;font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0370-0377,U+037A-037F,U+0384-038A,U+038C,U+038E-03A1,U+03A3-03FF}@font-face{font-family:Inter;font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB}@font-face{font-family:Inter;font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa25L7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}@font-face{font-family:Inter;font-style:normal;font-weight:700;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7W0Q5nw.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}@font-face{font-family:Inter;font-style:normal;font-weight:800;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2JL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0460-052F,U+1C80-1C8A,U+20B4,U+2DE0-2DFF,U+A640-A69F,U+FE2E-FE2F}@font-face{font-family:Inter;font-style:normal;font-weight:800;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa0ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}@font-face{font-family:Inter;font-style:normal;font-weight:800;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2ZL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+1F00-1FFF}@font-face{font-family:Inter;font-style:normal;font-weight:800;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0370-0377,U+037A-037F,U+0384-038A,U+038C,U+038E-03A1,U+03A3-03FF}@font-face{font-family:Inter;font-style:normal;font-weight:800;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa2pL7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB}@font-face{font-family:Inter;font-style:normal;font-weight:800;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa25L7W0Q5n-wU.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}@font-face{font-family:Inter;font-style:normal;font-weight:800;font-display:swap;src:url(https://fonts.gstatic.com/s/inter/v19/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7W0Q5nw.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}}@layer components{.popup-overlay{overflow-y:auto;display:none;position:fixed;top:0;left:0;width:100%;height:100%;padding:1rem 0;background:#161720b2}.popup-overlay.open{z-index:10000;display:flex;justify-content:center;align-items:stretch}.popup-overlay.open .popup-body{position:relative}.popup-overlay.open .popup-body .popup-content{overflow:auto}.popup-overlay .overlay-body{position:absolute;inset:0;width:100%;height:100%}.popup-overlay .popup-body{transition:all .3s ease-in-out;z-index:999999;background-color:#fff;border-radius:16px;width:auto;max-width:1375px;margin:auto}.popup-overlay .popup-body .icon-close{z-index:3;position:absolute;right:8px;top:7px;cursor:pointer;margin:0}.popup-overlay .popup-body .popup-content{max-height:90vh;max-width:95vw;overflow:unset}.popup-overlay .popup-body .popup-content::-webkit-scrollbar{display:none}@keyframes grow{0%{width:0}to{width:280px}}.plans{display:flex;flex-direction:column;gap:2rem;justify-content:center}.plans .card{position:relative;cursor:pointer;box-shadow:0 5px 10px #0000001a,0 113px 32px #0000;border:1px solid #cdd2d8;padding:1.5rem;border-radius:20px;display:flex;flex-direction:column;gap:1.5rem;font-size:14px;max-width:450px;flex:1}.plans .card.ring-plan{border-color:#a79eff;box-shadow:0 2px 4px #1e5ae180}.plans .card .card-title{display:flex;font-size:26px;text-align:start}.plans .card .price{font-size:2rem;font-weight:800;line-height:3rem}.plans .card .text-neutral-600.text-decoration-line-through{text-decoration-line:line-through}.plans .card .price~.text-neutral-600{margin-top:.25rem}.plans .card .price~.text-neutral-600:after{content:".";color:transparent}.plans .feature-toggle{display:inline-flex;justify-content:center;align-items:center;gap:.5rem;color:#161720;font-weight:600}.plans .feature-toggle svg path{stroke:#161720}.plans .feature-toggle[data-show=false] svg{transform:rotate(90deg)}.plans .feature-toggle[data-show=true] svg{transform:rotate(-90deg)}@media (min-width: 1024px){.plans .feature-toggle{display:none}}.plans .feature-list{display:grid;grid-template-columns:auto 1fr;gap:.5rem;line-height:1.25rem}.plans .feature-list svg{margin-top:3px}.plans [data-show-feature=false]{display:none}@media (min-width: 1024px){.plans [data-show-feature=false]{display:grid}}@media (min-width: 1024px){.plans{flex-direction:row}}.btn-subscription:after{content:"Get " attr(data-plan)}.subscriber .btn-subscription:after{content:"Upgrade to " attr(data-plan)}.ribbon-tag{--f: 15px;font-size:13.77px;line-height:20.66px;font-weight:800;position:absolute;top:0;color:#fff;padding:.1em 2em;background:linear-gradient(133deg,#f99f3b 60%,#f45e1a 80%);border-bottom:var(--f) solid rgba(0,0,0,.4666666667);clip-path:polygon(100% calc(100% - var(--f)),100% 100%,calc(100% - var(--f)) calc(100% - var(--f)),var(--f) calc(100% - var(--f)),0 100%,0 calc(100% - var(--f)),999px calc(100% - var(--f) - 999px),calc(100% - 999px) calc(100% - var(--f) - 999px));left:0;transform:translate(-29.2893218813%,-100%) rotate(-45deg);transform-origin:100% 100%}.payment-section{display:flex;flex-direction:column;padding:0 1.5rem 1.5rem}@media (min-width: 1024px){.payment-section{padding-top:1.5rem}}.limited-offer{position:relative;font-size:12px;font-weight:400;color:#fff;height:100%;margin-left:auto;padding:.5rem 1rem;display:flex;align-items:center;pointer-events:none}.limited-offer:before{content:"";position:absolute;background-color:var(--color-secondary-500);top:.25rem;bottom:.25rem;left:0;right:0;z-index:-1;border-radius:.5rem}#fair-usage{position:absolute;left:0;top:100%;font-size:12px;font-weight:500;text-align:center;width:100%;padding-top:12px;color:var(--t-neutral-600)}#footer{margin-top:24px;padding:0 40px}@media (max-width: 768px){#footer{padding:0 20px}}@media (max-width: 479px){#footer{padding:0 20px}}.container-footer{padding:0 16px}.container-footer .footer-top{padding:28.18px 0 38px;max-width:100vw;margin:0 auto}.container-footer .footer-contain{max-width:100vw;margin:15px auto 0;gap:7.5px;padding-left:var(--container-padding);padding-right:var(--container-padding);display:flex;justify-content:center;align-items:flex-start;flex-direction:column}@media (min-width: 1024px){.container-footer .footer-contain{margin-top:48px;gap:28px}}.container-footer .footer-contain .category-footer{white-space:pre}@media (min-width: 64rem){.container-footer .footer-contain .category-footer svg{display:none}}.container-footer .footer-contain .category-footer.active svg{transform:rotate(90deg)}.container-footer .footer-contain .item-footer{display:none}.container-footer .footer-contain .item-footer.active{display:block}.container-footer .footer-contain div{width:100%}.container-footer .footer-contain div .category-footer{font-size:13px;font-weight:600;line-height:19.5px;height:36px;align-items:center;margin-bottom:0;display:flex;justify-content:space-between}@media (min-width: 1024px){.container-footer .footer-contain div .category-footer{height:unset}}.container-footer .footer-contain div ul{margin-top:8px;column-count:1;column-gap:24px;width:100%;overflow:hidden}.container-footer .footer-contain div ul li{white-space:nowrap}.container-footer .footer-contain div ul li a{font-size:12px;font-weight:400;line-height:20px;margin-top:8px;cursor:pointer;color:var(--t-neutral-900);display:inline-block}.container-footer .footer-contain div ul li a:hover{color:var(--t-primary-500)}.container-footer .footer-copy-right{padding:30px 0 16px}.container-footer .footer-copy-right p{font-size:10px;font-weight:500;line-height:15px;text-align:center;color:var(--t-neutral-500)}@media (min-width: 768px){.container-footer .footer-contain .category-footer .icon__arrow__left{display:none}.container-footer .footer-contain .item-footer{display:block}.container-footer .footer-contain>div:first-of-type .item-footer{display:grid;grid-template-columns:1fr}}@media (min-width: 1024px){#footer{margin-top:unset;padding:0}.container-footer .footer-top{padding:30.8px 16px 24px;max-width:100vw;margin:0 auto}.container-footer .footer-top .logo-icon-footer{width:192.75px;height:32px}.container-footer .footer-top .icon-home{width:268px;height:44px}.container-footer .footer-contain{gap:24px;flex-direction:row}.container-footer .footer-contain div{width:33.3333333333%}.container-footer .footer-copy-right{padding:30px 0 16px}}#navigation-ssr{--t-bg-navigation: var(--t-neutral-200);grid-area:aside;display:flex;width:100%;transition:z-index .3s ease,visibility .3s ease;visibility:hidden;position:relative;z-index:var(--t-z-sidebar);overflow:hidden;pointer-events:none}#navigation-ssr:before{content:"";opacity:0;position:absolute;top:0;left:0;width:100%;height:100%;background-color:#17182180;z-index:-1;transition:opacity .3s ease}@media not all and (min-width: 64rem){#navigation-ssr{position:fixed;top:0;bottom:0}}@media (min-width: 64rem){#navigation-ssr{width:var(--t-w-sidebar);visibility:visible;z-index:var(--t-z-sidebar);pointer-events:auto}body:not(.signedin) #navigation-ssr{display:none}}#navigation-ssr[data-open=true]{visibility:visible;z-index:var(--t-z-sidebar);pointer-events:auto}#navigation-ssr[data-open=true]:before{opacity:1}#navigation{position:fixed;left:0;top:0;width:var(--t-w-sidebar);padding-bottom:1rem;background-color:var(--t-bg-navigation);display:flex;flex-direction:column;gap:1rem;height:100vh;font-weight:400;border-right:1px solid var(--t-neutral-300);transition:transform .3s ease-in-out,opacity .3s ease-in-out;transform:translate(-100%);opacity:0;z-index:var(--t-z-sidebar)}#navigation>*{padding-left:.5rem;padding-right:.5rem}@media (min-width: 64rem){#navigation{animation:fade-right .8s both;animation-timing-function:cubic-bezier(.4,0,.2,1);width:var(--t-w-sidebar-mini)}#navigation #navigation-body{width:var(--t-w-sidebar-mini);padding-top:1rem}}@media not all and (min-width: 64rem){#navigation{overflow-x:hidden!important;height:100%;border-top-right-radius:1rem;border-bottom-right-radius:1rem}}#navigation[data-open=true]{transform:translate(0);opacity:1}#navigation .nav-section{display:flex;flex-direction:column;gap:1px}#navigation .nav-item{--t-nav-bg-hover: #1e5ae11a;cursor:pointer;position:relative;display:flex;align-items:center;gap:.5rem;padding:.5rem .5rem .5rem 1rem;border:1px solid transparent;border-radius:99rem;color:var(--t-neutral-900);font-size:12px;font-weight:400;width:100%;transition:opacity .3s ease;overflow:hidden;flex-shrink:0}#navigation .nav-item .nav-icon{padding:2px}#navigation .nav-item .nav-icon use{transition:transform .15s ease;transform-origin:center}#navigation .nav-item:active .nav-icon use{transform:scale(.9)}#navigation .nav-item:active{background-color:var(--t-nav-bg-hover)}@media (hover: hover){#navigation .nav-item:not(:hover):not(:focus) .hover\:show{display:none}#navigation .nav-item:hover,#navigation .nav-item:focus{background-color:#00000014}#navigation .nav-item:hover .hover\:show,#navigation .nav-item:focus .hover\:show{display:flex}}#navigation .nav-item.active{color:var(--t-primary);background-color:var(--t-nav-bg-hover)}#navigation .nav-item.active img{filter:brightness(0) saturate(100%) invert(13%) sepia(99%) saturate(6555%) hue-rotate(250deg) brightness(90%) contrast(129%)}@media (min-width: 64rem){#navigation #navigation-body>.nav-section>.nav-item,#navigation #navigation-bottom>.nav-item{flex-direction:column;padding:.5rem 0 0;border-radius:0}#navigation #navigation-body>.nav-section>.nav-item .nav-item-content,#navigation #navigation-bottom>.nav-item .nav-item-content{font-size:10px}#navigation #navigation-body>.nav-section>.nav-item .nav-item-content~*,#navigation #navigation-bottom>.nav-item .nav-item-content~*{display:none}#navigation #navigation-body>.nav-section>.nav-item .nav-icon,#navigation #navigation-bottom>.nav-item .nav-icon{position:relative;border-radius:.25rem}#navigation #navigation-body>.nav-section>.nav-item:hover,#navigation #navigation-body>.nav-section>.nav-item:focus,#navigation #navigation-body>.nav-section>.nav-item:active,#navigation #navigation-body>.nav-section>.nav-item.active,#navigation #navigation-bottom>.nav-item:hover,#navigation #navigation-bottom>.nav-item:focus,#navigation #navigation-bottom>.nav-item:active,#navigation #navigation-bottom>.nav-item.active{background-color:transparent!important}#navigation #navigation-body>.nav-section>.nav-item:hover .nav-icon,#navigation #navigation-body>.nav-section>.nav-item:focus .nav-icon,#navigation #navigation-body>.nav-section>.nav-item:active .nav-icon,#navigation #navigation-body>.nav-section>.nav-item.active .nav-icon,#navigation #navigation-bottom>.nav-item:hover .nav-icon,#navigation #navigation-bottom>.nav-item:focus .nav-icon,#navigation #navigation-bottom>.nav-item:active .nav-icon,#navigation #navigation-bottom>.nav-item.active .nav-icon{color:var(--t-primary);background-color:var(--t-primary-50);box-shadow:var(--t-primary-50) 0 0 0 2px;width:80%;border-radius:99rem}}#navigation .nav-details{position:absolute;top:0;bottom:0;left:calc(100% - 1px);padding:1rem .5rem 0;background-color:var(--t-bg-navigation);overflow-y:auto;z-index:10;transition:opacity .5s ease,left .3s ease;width:100%;z-index:var(--t-z-sidebar)}#navigation .nav-details[data-show=false]{opacity:0;pointer-events:none}@media (min-width: 64rem){#navigation .nav-details{padding-bottom:1rem;width:calc(var(--t-w-sidebar) - 68px);border-top-right-radius:1rem;border-bottom-right-radius:1rem;border-right:1px solid var(--t-neutral-300)}[data-layout=edit-online] #navigation .nav-details{width:calc(var(--t-w-sidebar) + 1px)}}#navigation .nav-details .nav-details-bottom{position:sticky;bottom:0;background-color:var(--t-bg-navigation);padding-top:.5rem}#navigation #navigation-body{flex:1;display:flex;flex-direction:column;overflow-y:auto;overflow-x:hidden}@media (min-width: 64rem){#navigation #navigation-body{margin-left:0;margin-right:0;padding-left:0;padding-right:0;padding-top:1rem;scrollbar-width:none;-ms-overflow-style:none}#navigation #navigation-body::-webkit-scrollbar{display:none}}@media not all and (min-width: 64rem){#navigation #navigation-body{position:relative}#navigation #navigation-body[data-target]>.nav-section>.nav-item{opacity:0!important}#navigation #navigation-body[data-target]+#navigation-bottom{display:none}}#navigation #navigation-body[data-target] .nav-details{left:0}@media (min-width: 64rem){#navigation #navigation-body[data-target] .nav-details{left:calc(var(--t-w-sidebar-mini) - 1px)}}#navigation-template,#edit-online-sidebar{width:var(--t-w-sidebar);height:100vh;position:absolute;top:0;z-index:var(--t-z-sidebar);background:#fff;transition:all .3s ease-in-out}#navigation-template.active,#edit-online-sidebar.active{left:0}#navigation-template #dashboard-template-activity,#edit-online-sidebar #dashboard-template-activity{height:100%;overflow:hidden auto}#navigation-template #dashboard-template-activity>div,#edit-online-sidebar #dashboard-template-activity>div{padding:0;width:calc(var(--t-w-sidebar) - 24px);border-right:none;grid-template-rows:auto 1fr!important}#navigation-template #your-template-hydrate>div,#navigation-template #your-template-hydrate .my-templates-horizontal,#navigation-template #your-template-hydrate-csr>div,#navigation-template #your-template-hydrate-csr .my-templates-horizontal,#edit-online-sidebar #your-template-hydrate>div,#edit-online-sidebar #your-template-hydrate .my-templates-horizontal,#edit-online-sidebar #your-template-hydrate-csr>div,#edit-online-sidebar #your-template-hydrate-csr .my-templates-horizontal{width:calc(var(--t-w-sidebar) - 24px)}#navigation-template #your-template-hydrate .carousel-template-tab,#navigation-template #your-template-hydrate-csr .carousel-template-tab,#edit-online-sidebar #your-template-hydrate .carousel-template-tab,#edit-online-sidebar #your-template-hydrate-csr .carousel-template-tab{gap:12px}@media not all and (min-width: 64rem){.content-mask{width:100%;height:100%;background-color:#00000080}#navigation-template{width:100%;left:var(--t-w-sidebar-mini);top:100%;opacity:0;visibility:hidden;z-index:var(--t-z-offcanvas);border-right:1px solid var(--t-neutral-300);height:100%;background-color:transparent}#navigation-template.active{left:var(--t-w-sidebar-mini);top:0;opacity:1;visibility:visible}#navigation-template .template-tab-wrapper{width:100%;border-radius:16px 16px 0 0;position:absolute;padding-top:10px;bottom:56px;padding-bottom:0;height:calc(100dvh - 116px)}#navigation-template .template-tab-wrapper .template-tab-body_list{padding-bottom:0}#navigation-template .template-tab-top{position:relative;margin-bottom:0;padding-bottom:.5rem}#navigation-template .template-tab-header{padding:2px 0}#navigation-template #dashboard-template-activity{margin-top:16px}#navigation-template #dashboard-template-activity>div{width:100%}#navigation-template #your-template-hydrate>div,#navigation-template #your-template-hydrate .my-templates-horizontal,#navigation-template #your-template-hydrate-csr>div,#navigation-template #your-template-hydrate-csr .my-templates-horizontal{width:calc(100vw - 24px)}}#body-container{overflow:hidden;height:100dvh;max-width:100vw;display:flex;flex-direction:column;padding-left:0}@media (min-width: 64rem){.signedin #body-container{padding-left:var(--t-w-sidebar-mini)}#body-container[data-layout=edit-online],.signedin #body-container[data-layout=edit-online]{padding-left:calc(var(--t-w-sidebar) + var(--t-w-sidebar-mini))}body[data-navigation=opened] #body-container #navigation-ssr{visibility:visible;opacity:1;z-index:var(--t-z-sidebar)}}.main-content{overflow:auto;height:100dvh;max-width:100vw;position:relative;grid-template-areas:"aside header" "aside main" "aside footer" "aside bottom-banner";grid-template-columns:var(--t-w-sidebar) 1fr}#account-menu-hydrate{min-height:36px;display:flex;align-items:center}#account-menu-hydrate>div{width:100%}#loading-skeleton-ssr{position:fixed;left:var(--t-w-sidebar);width:calc(100% - var(--t-w-sidebar));z-index:var(--t-z-modal-backdrop)}@media (min-width: 1024px){.signedin #loading-skeleton-ssr{left:calc(var(--t-w-sidebar) + var(--t-w-sidebar-mini));width:calc(100% - var(--t-w-sidebar) - var(--t-w-sidebar-mini))}}@media not all and (min-width: 64rem){#loading-skeleton-ssr{left:0}}@media (min-width: 64rem){#navigation-top{display:none}}.mobile-menu-item{padding:8px 0;display:flex;justify-content:space-between;align-items:center}.mobile-menu-item>*{font-style:normal;font-size:12px;font-weight:400;line-height:150%}.mega-menu{position:fixed;left:-100%}@media (min-width: 1024px){#btn-show-menu-mobile{display:none!important}.mega-menu-items{position:relative;height:100%}.mega-menu-items>.mega-menu-item{height:100%;font-size:12px;font-weight:500;text-decoration:none;color:#000;padding:8px;gap:.5rem;display:flex;justify-content:center;align-items:center;cursor:pointer}.mega-menu-items:hover .mega-menu-list{display:block}.mega-menu-items:after{content:"";position:absolute;bottom:0;left:0;width:100%;height:2px;background-color:#2d5be3;transition:opacity .3s ease;opacity:0}.mega-menu-items:hover:after{opacity:1}.mega-menu{display:flex;height:100%;position:unset;left:unset}.mega-menu-list{text-align:center;position:absolute;left:0;top:56px;background:#fff;margin:0;display:none;box-shadow:0 2px 8px #0000001a,0 2px 4px #0000001a;z-index:10}.mega-shrink .mega-menu-list{top:40px}}@media (min-width: 1024px) and (min-width: 64rem) and (max-width: 1249px){.mega-menu-list{position:fixed;left:0;width:auto}}@media (min-width: 1024px){.mega-menu-list .section-title{font-style:normal;font-size:12px;font-weight:600;line-height:150%;color:#000;min-height:28px}.mega-menu-list li{line-height:1.8;min-height:28px}.mega-menu-list li .mega-menu-item{font-style:normal;font-size:12px;font-weight:500;line-height:150%;text-decoration:none;color:#333;white-space:pre}.mega-menu-list li .mega-menu-item:hover{color:#1e0dff}.mega-menu-list .menu-btn-wrapper{text-align:right;display:flex;gap:16px;justify-content:flex-end;padding:0 30px 30px}.mega-menu-list .menu-btn-wrapper .btn{font-style:normal;font-size:13px;font-weight:500;line-height:150%;padding:6px 20px;border-radius:999px}.mega-menu-list .items-wrapper{text-align:left;display:flex;padding:30px 30px 12px}.mega-menu-list .items-wrapper .column{margin-right:70px}.mega-menu-list .items-wrapper .column:last-child{margin-right:0}}@media (min-width: 1024px) and (min-width: 1250px){.mega-menu-list .items-wrapper{min-width:800px}}@media (min-width: 1024px) and (min-width: 64rem) and (max-width: 1249px){body[data-navigation=opened] #body-container .mega-menu-list{left:var(--t-w-sidebar);width:calc(100vw - var(--t-w-sidebar))}}@keyframes pulse{0%,to{opacity:1}50%{opacity:.4}}.has-tooltip{position:relative;cursor:pointer}@media (hover: hover){.has-tooltip:hover:after{opacity:1}}.has-tooltip:after{content:attr(data-tooltip);position:absolute;bottom:120%;left:50%;transform:translate(-50%);background-color:#333;color:#fff;padding:6px 10px;border-radius:4px;font-size:13px;white-space:nowrap;opacity:0;pointer-events:none;transition:opacity .2s ease;z-index:10}.ripple{display:flex!important;position:absolute;border-radius:50%;background:#0003;animation:ripple .6s linear;transform:scale(0);pointer-events:none}@keyframes ripple{to{transform:scale(3);opacity:0}}.nav-toggle{margin-left:.625rem}.signedin .offcanvas,.signedin .offcanvas-content{left:var(--t-w-sidebar-mini)!important}.signedin .show-edit-online-sidebar #edit-online-sidebar{left:calc(var(--t-w-sidebar-mini) + 2px)!important}#search-template{position:sticky;top:0;z-index:1;background-color:var(--t-bg-navigation)}@keyframes fade-right{0%{opacity:0;transform:translate(-2rem)}to{opacity:1;transform:translate(0)}}@layer components{header{display:flex;align-items:center;height:56px;padding:.5rem;gap:.5rem;position:sticky;top:0;background-color:#fff;z-index:var(--t-z-sidebar)}header:after{content:"";border-bottom:1px solid transparent;position:absolute;bottom:0;left:0;width:100%}@media (min-width: 64rem){header{padding-inline:1rem}}header .user-menu-container{display:inline;width:40px;height:40px}header .user-menu-container>span{position:relative;width:40px;height:40px;color:var(--t-neutral-900);font-weight:700;border:1px solid var(--t-neutral-300);border-radius:30px;display:flex;-webkit-box-align:center;align-items:center;-webkit-box-pack:center;justify-content:center;cursor:pointer;text-transform:uppercase;background-color:var(--t-neutral-200);font-size:15px}header .btn{font-size:12px!important}.has-scroll header:after{border-bottom-color:var(--t-neutral-300)}}.group_search_with_filter,.search-relative{position:relative}.search-box{display:flex;justify-content:space-between;align-items:center;padding:0;position:relative}.search-box .icon-loading-ripple{position:absolute;left:4px}.search-box .auto-complete-container{z-index:999;top:42px;left:0;width:100%;border-radius:12px;border:1px solid #cfd6dd;background-color:#fff;box-shadow:2px 12px 16px #1f283d33;margin:0;overflow-y:auto;position:absolute;padding-bottom:8px;max-height:418px;display:flex;flex-direction:column;transition:opacity .3s ease-in,filter .3s ease-in}.search-box .auto-complete-container.loading .search-result .skeleton1{display:flex}.search-box .auto-complete-container .result-container{overflow:auto;display:flex;flex-direction:column;width:100%;height:100%}.search-box .auto-complete-container .search-by-tags-container{padding:10px;position:relative;top:0;background-color:#fff}@media (min-width: 768px){.search-box .auto-complete-container .search-by-tags-container{padding:10px}}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content{width:100%;position:relative}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags{display:flex;justify-content:space-between;overflow-x:auto;scroll-behavior:smooth;gap:8px}@media (min-width: 768px){.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags{justify-content:unset}}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags .search-by-tag{display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:500;line-height:18px;text-align:center;padding:4px 12px;transition:all .3s ease-in-out;cursor:pointer;flex-shrink:0;border-radius:100px;border:1px solid #dee1e5}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags .search-by-tag#search-by-all{min-width:48px}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags .search-by-tag.active{background-color:#1e5ae11a;color:#1e0dff}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags .search-by-tag:hover{background-color:#1e5ae11a}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags .arrow{width:28px!important;height:28px!important}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags .arrow.arrow-left{left:-8px}.search-box .auto-complete-container .search-by-tags-container .search-by-tags-content .search-by-tags .arrow.arrow-right{right:-8px}.search-box .auto-complete-container .search-result{width:100%}.search-box .auto-complete-container .search-result li{padding:0 10px;font-size:14px}.search-box .auto-complete-container .search-result li.skeleton1{height:36px;display:none;justify-content:center;align-items:center;padding:9px 18px}.search-box .auto-complete-container .search-result li.skeleton1 .content{width:100%;height:100%}.search-box .auto-complete-container .search-result li>a{color:#000;width:100%;display:flex;gap:10px;padding:8px;font-size:14px;border-radius:6px;border:1px solid transparent}.search-box .auto-complete-container .search-result li>a:hover{background-color:var(--t-primary-10);border-color:var(--t-neutral-300);color:var(--t-neutral-900)}.search-box .auto-complete-container .search-result li>a em{background-color:transparent;font-weight:700;font-style:inherit}.search-box .auto-complete-container .search-result li li.skeleton1{display:none}.search-box .auto-complete-container .search-keyword{position:sticky;background-color:#fff;top:0;padding:0 8px}.search-box .auto-complete-container .search-keyword>a{color:#000;width:100%;display:flex;gap:10px;padding:8px;font-size:14px;border-radius:6px;border:1px solid transparent}.search-box .auto-complete-container .search-keyword>a em{font-weight:700;font-style:normal}.search-box .auto-complete-container .search-keyword>a:hover{border:1px solid #fff;background-color:var(--t-primary-10);border-color:var(--t-neutral-300);color:var(--t-neutral-900)}.search-box .auto-complete-container .search-keyword>a:hover img{filter:brightness(0) saturate(100%) invert(12%) sepia(86%) saturate(4057%) hue-rotate(244deg) brightness(119%) contrast(140%)}.search-box .auto-complete-container .list-with-icon>div{padding:10px 15px 5px;font-size:14px;border-top:1px solid #eaeaea}.search-box .auto-complete-container .list-with-icon>ul li{padding:0 10px;display:flex;align-items:center}.search-box .auto-complete-container .list-with-icon>ul li>div,.search-box .auto-complete-container .list-with-icon>ul li>a{padding:9px 8px;font-size:14px;display:flex;width:100%;align-items:center;border-radius:6px;border:1px solid transparent;transition:all .3s ease-in-out}.search-box .auto-complete-container .list-with-icon>ul li>div>i,.search-box .auto-complete-container .list-with-icon>ul li>a>i{margin-left:auto}.search-box .auto-complete-container .list-with-icon>ul li:hover{cursor:pointer}.search-box .auto-complete-container .list-with-icon>ul li:hover>div,.search-box .auto-complete-container .list-with-icon>ul li:hover>a{background-color:var(--t-primary-10);border-color:var(--t-neutral-300)}.search-box .auto-complete-container .list-with-icon>ul li>span,.search-box .auto-complete-container .list-with-icon>ul li a{color:#000;font-size:14px;font-weight:400}.search-box .auto-complete-container .list-with-icon>ul li a{display:flex}.search-box .auto-complete-container .list-with-icon>ul li img{margin-right:10px}.search-box .auto-complete-container .list-with-icon>ul li>i{margin-left:auto}.search-box .auto-complete-container .list-with-icon>ul li>i.base__icon__svg.w-16{width:16px;height:16px}.search-box .search-box-form{flex:1;display:flex;align-items:center;position:relative;width:unset;background:0 0;border:none}.search-box .drop-down{font-size:16px;font-weight:500;line-height:16px;display:flex;justify-content:space-between;align-items:center;color:#000;background:#fff;box-shadow:0 1px 3px #00000014;border-radius:99px;cursor:pointer;width:unset;gap:8px;padding:6px 10px}.search-box .drop-down span.drop-down-icon-dropdown{width:16px;height:16px}.search-box .generate-button{position:absolute;right:12px;display:flex;flex-direction:row;justify-content:none;align-items:center;height:32px;padding:6px 8px;cursor:pointer;border-radius:100px;background:#1e0dff}.search-box .generate-button img{width:16px;height:16px;margin-right:0}.search-box .generate-button span{display:none;color:#fff;font-size:13px;font-style:normal;font-weight:600;line-height:150%}.search-box .search-box-form button{min-width:24px;display:flex}@media (min-width: 1024px){.search-box .search-box-form button{min-width:48px}}.search-box .search-box-form button svg{width:13px;height:13px}.search-box .search-tags{padding:4px 8px;background-color:#fff;border-radius:99px;display:flex;align-items:center;gap:4px;max-height:24px}.search-box .search-tags>span{font-size:11px;font-weight:600;line-height:19.5px;color:#1f2124;text-transform:capitalize}@media (min-width: 1024px){.search-box .search-tags{padding:8px 12px;max-height:32px;gap:8px}.search-box .search-tags>span{font-size:13px}}#search-box-hero-banner-csr{width:100%}#search-box-hero-banner-csr .search-box .search-box-form button svg{width:13px;height:13px}@media (min-width: 1024px){#search-box-hero-banner-csr .search-box .search-box-form button{min-width:48px}#search-box-hero-banner-csr .search-box .search-box-form button svg{width:24px;height:24px}}@media (min-width: 1024px){.search-box .search-box-form .search-box-input{color:#aeb4bd;font-size:13px;font-style:normal;font-weight:600;line-height:150%}.search-box .drop-down{padding:14px 16px 14px 18px}.search-box .auto-complete-container li a{font-size:unset}.search-box .generate-button{display:flex;flex-direction:row;justify-content:none;align-items:center;height:32px;padding:6px 16px;cursor:pointer;border-radius:100px;background:#1e0dff}.search-box .generate-button img{width:16px;height:16px;margin-right:8px}.search-box .generate-button span{display:block;color:#fff;font-size:13px;font-style:normal;font-weight:600;line-height:150%}#search-box-hero-banner-csr{width:calc(100% - 200px);max-width:1028px}#search-box-hero-banner-csr .search-box .auto-complete-container{top:56px}#search-box-hero-banner-csr .search-box .icon-loading-ripple{width:48px}}.search-box-new{flex-grow:1}.search-box-new>button{padding-left:unset;padding-right:unset;position:absolute;min-width:unset;justify-content:center;width:2.375rem;height:2.375rem;display:flex;align-items:center}.search-box-new>button[aria-label=Search]{left:.25rem}.search-box-new>button.clear-search{left:unset;right:0}.search-box-new .form-control{padding-left:2.5rem;font-size:.75rem;min-height:2.375rem;font-weight:500;border:1px solid var(--t-neutral-300);color:var(--t-neutral-900)}.search-box-new .form-control::placeholder{color:var(--t-neutral-600)}.btn-group{display:flex;align-items:center;flex-direction:column;gap:.5rem}@media screen and (min-width: 64rem){.btn-group{flex-direction:row}}}@layer utilities{.smaller{font-size:13px}.pt-6{padding-top:1.5rem!important}body.signedin .un-auth{display:none!important}body:not(.signedin) .auth{display:none!important}}.tsqd-open-btn-container{transform:translate(.75rem,-2rem)}.tsqd-open-btn{width:1.25rem!important;height:1.25rem!important}#body-container .main-content::-webkit-scrollbar{display:none!important}

</style>
<style>
body.user-premium-plus #btn-pricing-csr,body.user-premium-team #btn-pricing-csr,body.user-pro-plus #btn-pricing-csr,body.user-pro-plus-5 #btn-pricing-csr,body.user-pro-plus-trial #btn-pricing-csr,body.user-premium-plus .banner-free,body.user-premium-team .banner-free,body.user-pro-plus .banner-free,body.user-pro-plus-5 .banner-free,body.user-pro-plus-trial .banner-free,body.user-premium-plus .banner-bottom,body.user-premium-team .banner-bottom,body.user-pro-plus .banner-bottom,body.user-pro-plus-5 .banner-bottom,body.user-pro-plus-trial .banner-bottom,body.user-premium-plus #btn-pricing,body.user-premium-team #btn-pricing,body.user-pro-plus #btn-pricing,body.user-pro-plus-5 #btn-pricing,body.user-pro-plus-trial #btn-pricing,body.user-premium-plus #product-banner,body.user-premium-team #product-banner,body.user-pro-plus #product-banner,body.user-pro-plus-5 #product-banner,body.user-pro-plus-trial #product-banner,body.user-premium-plus #pricing-banner,body.user-premium-team #pricing-banner,body.user-pro-plus #pricing-banner,body.user-pro-plus-5 #pricing-banner,body.user-pro-plus-trial #pricing-banner,body.user-premium-plus .banner-pro,body.user-premium-team .banner-pro,body.user-pro-plus .banner-pro,body.user-pro-plus-5 .banner-pro,body.user-pro-plus-trial .banner-pro,body.user-premium-plus .banner-bundle,body.user-premium-team .banner-bundle,body.user-pro-plus .banner-bundle,body.user-pro-plus-5 .banner-bundle,body.user-pro-plus-trial .banner-bundle,body.user-premium-plus .banner-bundle_business,body.user-premium-team .banner-bundle_business,body.user-pro-plus .banner-bundle_business,body.user-pro-plus-5 .banner-bundle_business,body.user-pro-plus-trial .banner-bundle_business,body.user-premium-plus .banner-pro_business,body.user-premium-team .banner-pro_business,body.user-pro-plus .banner-pro_business,body.user-pro-plus-5 .banner-pro_business,body.user-pro-plus-trial .banner-pro_business,body.user-premium-plus .sub-attribute-require,body.user-premium-team .sub-attribute-require,body.user-pro-plus .sub-attribute-require,body.user-pro-plus-5 .sub-attribute-require,body.user-pro-plus-trial .sub-attribute-require,body.user-premium-plus .notification-attribute-required,body.user-premium-team .notification-attribute-required,body.user-pro-plus .notification-attribute-required,body.user-pro-plus-5 .notification-attribute-required,body.user-pro-plus-trial .notification-attribute-required,body.user-premium-plus .question__sign__in,body.user-premium-team .question__sign__in,body.user-pro-plus .question__sign__in,body.user-pro-plus-5 .question__sign__in,body.user-pro-plus-trial .question__sign__in,body.user-premium-plus .banner-business-category,body.user-premium-team .banner-business-category,body.user-pro-plus .banner-business-category,body.user-pro-plus-5 .banner-business-category,body.user-pro-plus-trial .banner-business-category,body.user-premium-plus #suggest_banner,body.user-premium-team #suggest_banner,body.user-pro-plus #suggest_banner,body.user-pro-plus-5 #suggest_banner,body.user-pro-plus-trial #suggest_banner,body.user-premium-plus #button-pricing-menu-mobile,body.user-premium-team #button-pricing-menu-mobile,body.user-pro-plus #button-pricing-menu-mobile,body.user-pro-plus-5 #button-pricing-menu-mobile,body.user-pro-plus-trial #button-pricing-menu-mobile,body.user-premium-plus #banner-dashboard,body.user-premium-team #banner-dashboard,body.user-pro-plus #banner-dashboard,body.user-pro-plus-5 #banner-dashboard,body.user-pro-plus-trial #banner-dashboard,body.user-premium-plus #business-pricing-banner,body.user-premium-team #business-pricing-banner,body.user-pro-plus #business-pricing-banner,body.user-pro-plus-5 #business-pricing-banner,body.user-pro-plus-trial #business-pricing-banner,body.user-premium-plus .banner-container,body.user-premium-team .banner-container,body.user-pro-plus .banner-container,body.user-pro-plus-5 .banner-container,body.user-pro-plus-trial .banner-container,body.user-premium-plus .block-plan-price-container,body.user-premium-team .block-plan-price-container,body.user-pro-plus .block-plan-price-container,body.user-pro-plus-5 .block-plan-price-container,body.user-pro-plus-trial .block-plan-price-container{display:none!important}body.user-premium-plus #header.sticky,body.user-premium-team #header.sticky,body.user-pro-plus #header.sticky,body.user-pro-plus-5 #header.sticky,body.user-pro-plus-trial #header.sticky{top:0!important;height:auto;min-height:unset}body.user-premium-plus .section-content,body.user-premium-team .section-content,body.user-pro-plus .section-content,body.user-pro-plus-5 .section-content,body.user-pro-plus-trial .section-content{display:none}body.user-premium-plus .subscription-contact,body.user-premium-team .subscription-contact,body.user-pro-plus .subscription-contact,body.user-pro-plus-5 .subscription-contact,body.user-pro-plus-trial .subscription-contact{display:flex}body.user-premium-plus #header.sticky,body.user-premium-team #header.sticky,body.user-pro-plus #header.sticky,body.user-pro-plus-5 #header.sticky,body.user-pro-plus-trial #header.sticky,body#home_page.user-premium-plus #header,body#home_page.user-premium-team #header,body#home_page.user-pro-plus #header,body#home_page.user-pro-plus-5 #header,body#home_page.user-pro-plus-trial #header,body#file_format_landing_page.user-premium-plus #header,body#file_format_landing_page.user-premium-team #header,body#file_format_landing_page.user-pro-plus #header,body#file_format_landing_page.user-pro-plus-5 #header,body#file_format_landing_page.user-pro-plus-trial #header,body#main_category_page.user-premium-plus #header,body#main_category_page.user-premium-team #header,body#main_category_page.user-pro-plus #header,body#main_category_page.user-pro-plus-5 #header,body#main_category_page.user-pro-plus-trial #header,body#business_category_page.user-premium-plus #header,body#business_category_page.user-premium-team #header,body#business_category_page.user-pro-plus #header,body#business_category_page.user-pro-plus-5 #header,body#business_category_page.user-pro-plus-trial #header,body#home_category_page.user-premium-plus #header,body#home_category_page.user-premium-team #header,body#home_category_page.user-pro-plus #header,body#home_category_page.user-pro-plus-5 #header,body#home_category_page.user-pro-plus-trial #header{top:0!important}body.user-pro .banner-gopro,body.user-premium .banner-gopro,body.user-pro-5 .banner-gopro,body.user-pro-plus-trial .banner-gopro,body.user-ai-pro-trial .banner-gopro,body.user-ai-pro-trial-extra .banner-gopro,body.user-pro .banner-free,body.user-premium .banner-free,body.user-pro-5 .banner-free,body.user-pro-plus-trial .banner-free,body.user-ai-pro-trial .banner-free,body.user-ai-pro-trial-extra .banner-free,body.user-pro .banner-bundle,body.user-premium .banner-bundle,body.user-pro-5 .banner-bundle,body.user-pro-plus-trial .banner-bundle,body.user-ai-pro-trial .banner-bundle,body.user-ai-pro-trial-extra .banner-bundle,body.user-pro .banner-bundle_business,body.user-premium .banner-bundle_business,body.user-pro-5 .banner-bundle_business,body.user-pro-plus-trial .banner-bundle_business,body.user-ai-pro-trial .banner-bundle_business,body.user-ai-pro-trial-extra .banner-bundle_business,body.user-pro #business-pricing-banner,body.user-premium #business-pricing-banner,body.user-pro-5 #business-pricing-banner,body.user-pro-plus-trial #business-pricing-banner,body.user-ai-pro-trial #business-pricing-banner,body.user-ai-pro-trial-extra #business-pricing-banner,body.user-pro .banner-pro_business,body.user-premium .banner-pro_business,body.user-pro-5 .banner-pro_business,body.user-pro-plus-trial .banner-pro_business,body.user-ai-pro-trial .banner-pro_business,body.user-ai-pro-trial-extra .banner-pro_business,body.user-pro .banner-pro,body.user-premium .banner-pro,body.user-pro-5 .banner-pro,body.user-pro-plus-trial .banner-pro,body.user-ai-pro-trial .banner-pro,body.user-ai-pro-trial-extra .banner-pro,body.user-pro .banner-bottom,body.user-premium .banner-bottom,body.user-pro-5 .banner-bottom,body.user-pro-plus-trial .banner-bottom,body.user-ai-pro-trial .banner-bottom,body.user-ai-pro-trial-extra .banner-bottom,body.user-pro #pricing-banner,body.user-premium #pricing-banner,body.user-pro-5 #pricing-banner,body.user-pro-plus-trial #pricing-banner,body.user-ai-pro-trial #pricing-banner,body.user-ai-pro-trial-extra #pricing-banner,body.user-pro .sub-attribute-require,body.user-premium .sub-attribute-require,body.user-pro-5 .sub-attribute-require,body.user-pro-plus-trial .sub-attribute-require,body.user-ai-pro-trial .sub-attribute-require,body.user-ai-pro-trial-extra .sub-attribute-require,body.user-pro .notification-attribute-required,body.user-premium .notification-attribute-required,body.user-pro-5 .notification-attribute-required,body.user-pro-plus-trial .notification-attribute-required,body.user-ai-pro-trial .notification-attribute-required,body.user-ai-pro-trial-extra .notification-attribute-required,body.user-pro .question__sign__in,body.user-premium .question__sign__in,body.user-pro-5 .question__sign__in,body.user-pro-plus-trial .question__sign__in,body.user-ai-pro-trial .question__sign__in,body.user-ai-pro-trial-extra .question__sign__in,body.user-pro .banner-landing-category,body.user-premium .banner-landing-category,body.user-pro-5 .banner-landing-category,body.user-pro-plus-trial .banner-landing-category,body.user-ai-pro-trial .banner-landing-category,body.user-ai-pro-trial-extra .banner-landing-category,body.user-pro #product-banner,body.user-premium #product-banner,body.user-pro-5 #product-banner,body.user-pro-plus-trial #product-banner,body.user-ai-pro-trial #product-banner,body.user-ai-pro-trial-extra #product-banner,body.user-pro .banner-container,body.user-premium .banner-container,body.user-pro-5 .banner-container,body.user-pro-plus-trial .banner-container,body.user-ai-pro-trial .banner-container,body.user-ai-pro-trial-extra .banner-container,body.user-pro #suggest_banner,body.user-premium #suggest_banner,body.user-pro-5 #suggest_banner,body.user-pro-plus-trial #suggest_banner,body.user-ai-pro-trial #suggest_banner,body.user-ai-pro-trial-extra #suggest_banner{display:none!important}body.user-pro #header.sticky,body.user-premium #header.sticky,body.user-pro-5 #header.sticky,body.user-pro-plus-trial #header.sticky,body.user-ai-pro-trial #header.sticky,body.user-ai-pro-trial-extra #header.sticky{height:auto;min-height:unset}body.user-pro .subscription.pro,body.user-premium .subscription.pro,body.user-pro-5 .subscription.pro,body.user-pro-plus-trial .subscription.pro,body.user-ai-pro-trial .subscription.pro,body.user-ai-pro-trial-extra .subscription.pro,body.user-pro #banner-dashboard,body.user-premium #banner-dashboard,body.user-pro-5 #banner-dashboard,body.user-pro-plus-trial #banner-dashboard,body.user-ai-pro-trial #banner-dashboard,body.user-ai-pro-trial-extra #banner-dashboard{display:none!important}body.user-pro #header.sticky,body.user-premium #header.sticky,body.user-pro-5 #header.sticky,body.user-pro-plus-trial #header.sticky,body.user-ai-pro-trial #header.sticky,body.user-ai-pro-trial-extra #header.sticky,body#home_page.user-pro #header,body#home_page.user-premium #header,body#home_page.user-pro-5 #header,body#home_page.user-pro-plus-trial #header,body#home_page.user-ai-pro-trial #header,body#home_page.user-ai-pro-trial-extra #header,body#file_format_landing_page.user-pro #header,body#file_format_landing_page.user-premium #header,body#file_format_landing_page.user-pro-5 #header,body#file_format_landing_page.user-pro-plus-trial #header,body#file_format_landing_page.user-ai-pro-trial #header,body#file_format_landing_page.user-ai-pro-trial-extra #header,body#main_category_page.user-pro #header,body#main_category_page.user-premium #header,body#main_category_page.user-pro-5 #header,body#main_category_page.user-pro-plus-trial #header,body#main_category_page.user-ai-pro-trial #header,body#main_category_page.user-ai-pro-trial-extra #header,body#business_category_page.user-pro #header,body#business_category_page.user-premium #header,body#business_category_page.user-pro-5 #header,body#business_category_page.user-pro-plus-trial #header,body#business_category_page.user-ai-pro-trial #header,body#business_category_page.user-ai-pro-trial-extra #header,body#home_category_page.user-pro #header,body#home_category_page.user-premium #header,body#home_category_page.user-pro-5 #header,body#home_category_page.user-pro-plus-trial #header,body#home_category_page.user-ai-pro-trial #header,body#home_category_page.user-ai-pro-trial-extra #header{top:0!important}body#trial_page.user-pro .subscription-contact,body#trial_page.user-premium .subscription-contact,body#trial_page.user-pro-5 .subscription-contact,body#trial_page.user-pro-plus-trial .subscription-contact,body#trial_page.user-ai-pro-trial .subscription-contact,body#trial_page.user-ai-pro-trial-extra .subscription-contact{display:flex}body.signedin #question-sign-in{display:none}@keyframes spin{0%{transform:rotate(0)}to{transform:rotate(360deg)}}.spinner{display:inline-block;border:6px solid rgb(208,203,203);border-top:6px solid #fff;border-radius:50%;width:40px;height:40px;animation:spin .75s linear infinite}.loading_global{display:none;position:fixed;top:0;left:0;z-index:99999999999;width:100%;height:100%;overflow:hidden;display:flex;justify-content:center;align-items:center;background:#00000080}.loading_global #ripple-loading-icon,.loading_global img{width:60px}.spinner{border-top:6px solid rgba(0,0,0,0)}.loader-container{width:100%;height:100%;display:flex;justify-content:center;align-items:center}.overlay{background:#00000080}.arrow{display:none;flex-wrap:nowrap;border:1px solid rgb(225,228,232);border-radius:99px;align-items:center;justify-content:center;width:32px;height:32px;position:absolute;top:50%;transform:translateY(-50%);background:#fff;cursor:pointer;z-index:2}.arrow.arrow-left{left:0}.arrow.arrow-right{right:0}#pseudo-layer{position:fixed;inset:0;z-index:1001;background-color:#00000080;display:none}img.skip-loading{display:inline-block!important;opacity:0!important}._hj_feedback_container.show-banner{position:relative;z-index:2}a{text-decoration:none}#btn-back-mobile{display:none}.signedin #btn-back-mobile{display:flex}.signedin #start-free{pointer-events:none!important;cursor:not-allowed!important}.signedin #mega-menu,.signedin .breadcrumb,.signedin #btn-show-menu-mobile{display:none}.signedin#home_page #btn-show-menu-mobile{display:flex}.section__carousel{position:relative;width:100%;overflow:hidden}.section__carousel>div{min-height:40px;align-items:center;display:flex;gap:12px;overflow-x:scroll;overflow-y:hidden;scroll-behavior:smooth;width:100%}.section__carousel>div::-webkit-scrollbar{display:none}.section__carousel>ul::-webkit-scrollbar{display:none}.section__carousel .btn-slider{position:absolute;top:50%;transform:translateY(-50%);width:32px;height:32px;background:#fff;box-shadow:0 1px 3px #0000001f;border-radius:50%;z-index:1;opacity:0}.section__carousel .btn-slider svg{width:16px;height:16px}.section__carousel .btn-slider:before{content:"";width:24px;height:100%;position:absolute;top:50%;transform:translateY(-50%);z-index:1}@media (max-width: 1240px){.section__carousel .btn-slider{display:none}}.section__carousel .btn-slider-prev{left:8px}.section__carousel .btn-slider-prev:before{left:-12px;background:linear-gradient(-90deg,#fff0,#fff)}.section__carousel .btn-slider-prev.btn-slider-prev-active{opacity:1;pointer-events:auto}.section__carousel .btn-slider-next{right:8px}.section__carousel .btn-slider-next:before{right:-12px;background:linear-gradient(90deg,#fff0,#fff)}.section__carousel .btn-slider-next.btn-slider-next-active{opacity:1;pointer-events:auto}.products-masonry ul{column-count:4;gap:32px}@media (min-width: 1441px){.products-masonry ul{column-count:5}}.products-masonry li{display:inline-block;-webkit-column-break-inside:avoid;page-break-inside:avoid;break-inside:avoid}#suggest_banner{-webkit-tap-highlight-color:transparent;position:fixed;z-index:10000;left:-200%;bottom:24px;cursor:pointer;transition:left 1s}#suggest_banner img.bg-banner{max-width:428px;background-color:#fff;width:100%;height:auto;object-fit:cover;border-radius:12px;border:1px solid #cdd2d8;box-shadow:0 0 48px #0000001f}#suggest_banner.show{left:5%}#close_suggest{width:80px;height:80px;right:0;top:0;position:absolute}#close_suggest i{position:absolute;top:20px;right:20px;width:15px;height:15px;margin-right:0}.hide{display:none!important}@media screen and (max-width: 480px){#suggest_banner{max-width:100%;width:100%;bottom:0}#suggest_banner.show{left:0}}body{overflow:hidden}body #header .logo>a>p{display:none;font-size:13px;font-weight:600;line-height:19.5px;text-align:left;color:#1e0dff;margin-left:16px}body #recent-section{display:none}body.signedin #recent-section{display:block}body.signedin #header #auth-section-csr{display:none}body.signedin footer{display:none!important}body.user-premium-plus #header,body.user-premium-team #header,body.user-pro-plus #header,body.user-pro-plus-5 #header,body.user-pro-plus-trial #header{top:0}body.user-premium-plus #btn-unlimited,body.user-premium-team #btn-unlimited,body.user-pro-plus #btn-unlimited,body.user-pro-plus-5 #btn-unlimited,body.user-pro-plus-trial #btn-unlimited{display:none!important}body.user-premium-plus #subscription,body.user-premium-plus #subscription-pro,body.user-premium-team #subscription,body.user-premium-team #subscription-pro,body.user-pro-plus #subscription,body.user-pro-plus #subscription-pro,body.user-pro-plus-5 #subscription,body.user-pro-plus-5 #subscription-pro,body.user-pro-plus-trial #subscription,body.user-pro-plus-trial #subscription-pro{background-color:#cdd1d7;color:#000;pointer-events:none;cursor:not-allowed}body.user-pro #btn-unlimited,body.user-premium #btn-unlimited,body.user-pro-5 #btn-unlimited,body.user-pro-plus-trial #btn-unlimited,body.user-ai-pro-trial #btn-unlimited,body.user-ai-pro-trial-extra #btn-unlimited{display:none!important}body.user-premium-plus #btn-pricing-csr,body.user-premium-plus #btn-pricing{display:inline-flex!important}body#business_home_page #header.sticky,body#business_category_page #header.sticky{top:0;height:auto;min-height:unset}body#single_page #pricing-banner,body#business_home_page #pricing-banner,body#business_category_page #pricing-banner,body[page-type=business] #pricing-banner{display:none}body .main-container{display:block}body .main-container .side-bar{display:none;background:#fff}body .main-container .side-bar.active-dashboard{display:block;z-index:99999}body .main-container .main-content{flex:1;min-width:0}body.non-scroll{overflow:hidden}#header{background-color:#fff}body #header{position:sticky;z-index:4}body #pricing-banner{position:sticky;top:0;z-index:1}body.user-pro-plus #header,body.user-pro-plus-5 #header{top:0}@media (min-width: 1024px){body body#home_page #pricing-banner{position:sticky;top:0;z-index:3}body#file_format_landing_page #header{top:0}body#ai_page .body-container,body#edit_online .body-container,body#edit-online-activity .body-container{grid-template-areas:"aside main-container";grid-template-columns:var(--t-w-sidebar) minmax(0,1fr)}body#ai_page .body-container #dashboard,body#edit_online .body-container #dashboard,body#edit-online-activity .body-container #dashboard{display:unset;z-index:calc(var(--t-z-sidebar) + 1)}body .main-container{display:flex;flex-direction:column;grid-area:main-container}body .main-container .side-bar{flex:0 0 48px;min-width:0;display:block}body .main-container .main-content{flex:1;min-width:0;max-height:100vh;position:relative}body#home_page .main-content,body#file_format_landing_page .main-content,body#landing_page .main-content,body#search_page .main-content,body#main_category_page .main-content,body#business_category_page .main-content,body#home_category_page .main-content{z-index:1}body#home_page .main-content aside #dashboard #dialog-content,body#file_format_landing_page .main-content aside #dashboard #dialog-content,body#landing_page .main-content aside #dashboard #dialog-content,body#search_page .main-content aside #dashboard #dialog-content,body#main_category_page .main-content aside #dashboard #dialog-content,body#business_category_page .main-content aside #dashboard #dialog-content,body#home_category_page .main-content aside #dashboard #dialog-content{top:153px!important}body#home_page #header,body#file_format_landing_page #header,body#landing_page #header,body#search_page #header,body#main_category_page #header,body#business_category_page #header,body#home_category_page #header{top:0}body#home_page.user-pro .main-content aside #dashboard #dialog-content,body#home_page.user-pro-5 .main-content aside #dashboard #dialog-content,body#home_page.user-pro-plus .main-content aside #dashboard #dialog-content,body#home_page.user-pro-plus-trial .main-content aside #dashboard #dialog-content,body#home_page.user-pro-plus-5 .main-content aside #dashboard #dialog-content,body#home_page.user-premium-team .main-content aside #dashboard #dialog-content,body#home_page.user-ai-pro-trial .main-content aside #dashboard #dialog-content,body#home_page.user-ai-pro-trial-extra .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-pro .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-pro-5 .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-pro-plus .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-pro-plus-trial .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-pro-plus-5 .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-premium-team .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-ai-pro-trial .main-content aside #dashboard #dialog-content,body#file_format_landing_page.user-ai-pro-trial-extra .main-content aside #dashboard #dialog-content,body#landing_page.user-pro .main-content aside #dashboard #dialog-content,body#landing_page.user-pro-5 .main-content aside #dashboard #dialog-content,body#landing_page.user-pro-plus .main-content aside #dashboard #dialog-content,body#landing_page.user-pro-plus-trial .main-content aside #dashboard #dialog-content,body#landing_page.user-pro-plus-5 .main-content aside #dashboard #dialog-content,body#landing_page.user-premium-team .main-content aside #dashboard #dialog-content,body#landing_page.user-ai-pro-trial .main-content aside #dashboard #dialog-content,body#landing_page.user-ai-pro-trial-extra .main-content aside #dashboard #dialog-content,body#search_page.user-pro .main-content aside #dashboard #dialog-content,body#search_page.user-pro-5 .main-content aside #dashboard #dialog-content,body#search_page.user-pro-plus .main-content aside #dashboard #dialog-content,body#search_page.user-pro-plus-trial .main-content aside #dashboard #dialog-content,body#search_page.user-pro-plus-5 .main-content aside #dashboard #dialog-content,body#search_page.user-premium-team .main-content aside #dashboard #dialog-content,body#search_page.user-ai-pro-trial .main-content aside #dashboard #dialog-content,body#search_page.user-ai-pro-trial-extra .main-content aside #dashboard #dialog-content,body#main_category_page.user-pro .main-content aside #dashboard #dialog-content,body#main_category_page.user-pro-5 .main-content aside #dashboard #dialog-content,body#main_category_page.user-pro-plus .main-content aside #dashboard #dialog-content,body#main_category_page.user-pro-plus-trial .main-content aside #dashboard #dialog-content,body#main_category_page.user-pro-plus-5 .main-content aside #dashboard #dialog-content,body#main_category_page.user-premium-team .main-content aside #dashboard #dialog-content,body#main_category_page.user-ai-pro-trial .main-content aside #dashboard #dialog-content,body#main_category_page.user-ai-pro-trial-extra .main-content aside #dashboard #dialog-content,body#business_category_page.user-pro .main-content aside #dashboard #dialog-content,body#business_category_page.user-pro-5 .main-content aside #dashboard #dialog-content,body#business_category_page.user-pro-plus .main-content aside #dashboard #dialog-content,body#business_category_page.user-pro-plus-trial .main-content aside #dashboard #dialog-content,body#business_category_page.user-pro-plus-5 .main-content aside #dashboard #dialog-content,body#business_category_page.user-premium-team .main-content aside #dashboard #dialog-content,body#business_category_page.user-ai-pro-trial .main-content aside #dashboard #dialog-content,body#business_category_page.user-ai-pro-trial-extra .main-content aside #dashboard #dialog-content,body#home_category_page.user-pro .main-content aside #dashboard #dialog-content,body#home_category_page.user-pro-5 .main-content aside #dashboard #dialog-content,body#home_category_page.user-pro-plus .main-content aside #dashboard #dialog-content,body#home_category_page.user-pro-plus-trial .main-content aside #dashboard #dialog-content,body#home_category_page.user-pro-plus-5 .main-content aside #dashboard #dialog-content,body#home_category_page.user-premium-team .main-content aside #dashboard #dialog-content,body#home_category_page.user-ai-pro-trial .main-content aside #dashboard #dialog-content,body#home_category_page.user-ai-pro-trial-extra .main-content aside #dashboard #dialog-content{top:103px!important}body#home_page.user-pro .subscription-container,body#home_page.user-pro-5 .subscription-container,body#home_page.user-pro-plus .subscription-container,body#home_page.user-pro-plus-trial .subscription-container,body#home_page.user-pro-plus-5 .subscription-container,body#home_page.user-premium-team .subscription-container,body#home_page.user-ai-pro-trial .subscription-container,body#home_page.user-ai-pro-trial-extra .subscription-container,body#file_format_landing_page.user-pro .subscription-container,body#file_format_landing_page.user-pro-5 .subscription-container,body#file_format_landing_page.user-pro-plus .subscription-container,body#file_format_landing_page.user-pro-plus-trial .subscription-container,body#file_format_landing_page.user-pro-plus-5 .subscription-container,body#file_format_landing_page.user-premium-team .subscription-container,body#file_format_landing_page.user-ai-pro-trial .subscription-container,body#file_format_landing_page.user-ai-pro-trial-extra .subscription-container,body#landing_page.user-pro .subscription-container,body#landing_page.user-pro-5 .subscription-container,body#landing_page.user-pro-plus .subscription-container,body#landing_page.user-pro-plus-trial .subscription-container,body#landing_page.user-pro-plus-5 .subscription-container,body#landing_page.user-premium-team .subscription-container,body#landing_page.user-ai-pro-trial .subscription-container,body#landing_page.user-ai-pro-trial-extra .subscription-container,body#search_page.user-pro .subscription-container,body#search_page.user-pro-5 .subscription-container,body#search_page.user-pro-plus .subscription-container,body#search_page.user-pro-plus-trial .subscription-container,body#search_page.user-pro-plus-5 .subscription-container,body#search_page.user-premium-team .subscription-container,body#search_page.user-ai-pro-trial .subscription-container,body#search_page.user-ai-pro-trial-extra .subscription-container,body#main_category_page.user-pro .subscription-container,body#main_category_page.user-pro-5 .subscription-container,body#main_category_page.user-pro-plus .subscription-container,body#main_category_page.user-pro-plus-trial .subscription-container,body#main_category_page.user-pro-plus-5 .subscription-container,body#main_category_page.user-premium-team .subscription-container,body#main_category_page.user-ai-pro-trial .subscription-container,body#main_category_page.user-ai-pro-trial-extra .subscription-container,body#business_category_page.user-pro .subscription-container,body#business_category_page.user-pro-5 .subscription-container,body#business_category_page.user-pro-plus .subscription-container,body#business_category_page.user-pro-plus-trial .subscription-container,body#business_category_page.user-pro-plus-5 .subscription-container,body#business_category_page.user-premium-team .subscription-container,body#business_category_page.user-ai-pro-trial .subscription-container,body#business_category_page.user-ai-pro-trial-extra .subscription-container,body#home_category_page.user-pro .subscription-container,body#home_category_page.user-pro-5 .subscription-container,body#home_category_page.user-pro-plus .subscription-container,body#home_category_page.user-pro-plus-trial .subscription-container,body#home_category_page.user-pro-plus-5 .subscription-container,body#home_category_page.user-premium-team .subscription-container,body#home_category_page.user-ai-pro-trial .subscription-container,body#home_category_page.user-ai-pro-trial-extra .subscription-container{display:none}body#home_page.user-pro .navigation .main-menu li .sub-menu,body#home_page.user-pro-5 .navigation .main-menu li .sub-menu,body#home_page.user-pro-plus .navigation .main-menu li .sub-menu,body#home_page.user-pro-plus-trial .navigation .main-menu li .sub-menu,body#home_page.user-pro-plus-5 .navigation .main-menu li .sub-menu,body#home_page.user-premium-team .navigation .main-menu li .sub-menu,body#home_page.user-ai-pro-trial .navigation .main-menu li .sub-menu,body#home_page.user-ai-pro-trial-extra .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-pro .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-pro-5 .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-pro-plus .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-pro-plus-trial .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-pro-plus-5 .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-premium-team .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-ai-pro-trial .navigation .main-menu li .sub-menu,body#file_format_landing_page.user-ai-pro-trial-extra .navigation .main-menu li .sub-menu,body#landing_page.user-pro .navigation .main-menu li .sub-menu,body#landing_page.user-pro-5 .navigation .main-menu li .sub-menu,body#landing_page.user-pro-plus .navigation .main-menu li .sub-menu,body#landing_page.user-pro-plus-trial .navigation .main-menu li .sub-menu,body#landing_page.user-pro-plus-5 .navigation .main-menu li .sub-menu,body#landing_page.user-premium-team .navigation .main-menu li .sub-menu,body#landing_page.user-ai-pro-trial .navigation .main-menu li .sub-menu,body#landing_page.user-ai-pro-trial-extra .navigation .main-menu li .sub-menu,body#search_page.user-pro .navigation .main-menu li .sub-menu,body#search_page.user-pro-5 .navigation .main-menu li .sub-menu,body#search_page.user-pro-plus .navigation .main-menu li .sub-menu,body#search_page.user-pro-plus-trial .navigation .main-menu li .sub-menu,body#search_page.user-pro-plus-5 .navigation .main-menu li .sub-menu,body#search_page.user-premium-team .navigation .main-menu li .sub-menu,body#search_page.user-ai-pro-trial .navigation .main-menu li .sub-menu,body#search_page.user-ai-pro-trial-extra .navigation .main-menu li .sub-menu,body#main_category_page.user-pro .navigation .main-menu li .sub-menu,body#main_category_page.user-pro-5 .navigation .main-menu li .sub-menu,body#main_category_page.user-pro-plus .navigation .main-menu li .sub-menu,body#main_category_page.user-pro-plus-trial .navigation .main-menu li .sub-menu,body#main_category_page.user-pro-plus-5 .navigation .main-menu li .sub-menu,body#main_category_page.user-premium-team .navigation .main-menu li .sub-menu,body#main_category_page.user-ai-pro-trial .navigation .main-menu li .sub-menu,body#main_category_page.user-ai-pro-trial-extra .navigation .main-menu li .sub-menu,body#business_category_page.user-pro .navigation .main-menu li .sub-menu,body#business_category_page.user-pro-5 .navigation .main-menu li .sub-menu,body#business_category_page.user-pro-plus .navigation .main-menu li .sub-menu,body#business_category_page.user-pro-plus-trial .navigation .main-menu li .sub-menu,body#business_category_page.user-pro-plus-5 .navigation .main-menu li .sub-menu,body#business_category_page.user-premium-team .navigation .main-menu li .sub-menu,body#business_category_page.user-ai-pro-trial .navigation .main-menu li .sub-menu,body#business_category_page.user-ai-pro-trial-extra .navigation .main-menu li .sub-menu,body#home_category_page.user-pro .navigation .main-menu li .sub-menu,body#home_category_page.user-pro-5 .navigation .main-menu li .sub-menu,body#home_category_page.user-pro-plus .navigation .main-menu li .sub-menu,body#home_category_page.user-pro-plus-trial .navigation .main-menu li .sub-menu,body#home_category_page.user-pro-plus-5 .navigation .main-menu li .sub-menu,body#home_category_page.user-premium-team .navigation .main-menu li .sub-menu,body#home_category_page.user-ai-pro-trial .navigation .main-menu li .sub-menu,body#home_category_page.user-ai-pro-trial-extra .navigation .main-menu li .sub-menu{top:56px}body.publisher .body-container aside#dashboard,body.signedin .body-container aside#dashboard{display:unset}body.publisher .body-container .side-bar-content,body.signedin .body-container .side-bar-content{opacity:0}body.publisher #btn-show-menu-mobile,body.signedin #btn-show-menu-mobile{display:flex}body.publisher .breadcrumb,body.signedin .breadcrumb{display:block}#header.sticky{top:0;height:auto}}iframe[id=launcher]{z-index:var(--t-z-offcanvas-backdrop)!important}body #product-pre-load{display:none}.has-faded{position:relative}.has-faded .fade{position:absolute;top:0;background-image:linear-gradient(to left,#fff0,#fff);width:100px;height:100%;z-index:2;display:none;animation:fade-in 1s ease-in-out}.has-faded .fade.right{right:0;background-image:linear-gradient(to right,#fff0,#fff)}.fs-1{font-size:2rem}.fs-6{font-size:.9375rem}iframe .u-userLauncherColor:not([disabled]){background-color:#1e0dff!important}#header{top:0}#header .top-header{gap:6px;height:56px}#header .top-header .group_search_with_filter{height:56px;transition:.3s height ease-in-out;z-index:1}#header .top-header .group_search_with_filter #search-box.new-home-search .drop-down,#header .top-header .group_search_with_filter #search-box.new-home-search .generate-button{display:none}#header .top-header .group_search_with_filter #search-box .auto-complete-container{top:46px}.container-new-header{width:100vw;position:relative}@media (min-width: 1024px){.container-new-header{max-width:100vw;padding:0 var(--container-padding)}}.container-new-header #tags-container{display:flex;transition:max-height .5s ease 0s}.container-new-header .top-header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap}.container-new-header .top-header .logo{display:flex;justify-content:flex-start;align-items:center;width:auto;height:20px;flex-shrink:0}.container-new-header .top-header .logo .template{width:93.76px;height:16px}.container-new-header .top-header .logo a{display:inline-flex;justify-content:center;align-items:center;text-decoration:none;color:#161720}.container-new-header .top-header .logo button{display:flex;justify-content:center;align-items:center;margin-right:8px;cursor:pointer}.container-new-header .top-header .logo button>img{width:18px;height:18px}.container-new-header .top-header .group_search_with_filter{display:flex;justify-content:flex-start;align-items:center;order:3;width:100%;gap:10px}.container-new-header .top-header .group_search_with_filter #search-box-csr{width:100%}.container-new-header .top-header .group_search_with_filter .search-box{order:unset;width:100%;margin:0 8px 0 0}.container-new-header .top-header .group_search_with_filter .search-box .drop-down{font-size:12px;font-weight:500;line-height:12px;width:unset;gap:8px;padding:4px 8px}.container-new-header .top-header .group_search_with_filter .search-box .drop-down .item-drop-down{white-space:nowrap}.container-new-header .top-header .group_search_with_filter .search-box .search-box-input{color:#1f2124;font-size:12px;font-weight:500;line-height:18px;padding:12px 40px;border:1px solid #cfd6dd;border-radius:99px}.container-new-header .top-header .group_search_with_filter .search-box button svg{width:14px;height:14px}.container-new-header .top-header .group_search_with_filter .search-box .icon-start{display:none}@media (min-width: 1024px){.container-new-header .top-header .group_search_with_filter .search-box .icon-start{display:unset}}.container-new-header .top-header{flex-wrap:nowrap;height:47px}.container-new-header .top-header .group_search_with_filter{background-color:#fff}.container-new-header .top-header .group_search_with_filter .search-by-tags::-webkit-scrollbar{display:none}.container-new-header .top-header .group_search_with_filter #search-box-csr{transition:width .3s ease-in-out!important;background-color:#fff}.container-new-header .top-header .group_search_with_filter #search-box-csr.active{position:absolute;right:0}.container-new-header .top-header{flex-wrap:nowrap}.container-new-header #search-box>button{display:none}.container-new-header #search-box.search-box-new input{padding-left:.5rem;padding-right:.5rem}#main_category_page .search-box-form>button,#business_category_page .search-box-form>button,#home_category_page .search-box-form>button,#landing_page .search-box-form>button,#file_format_landing_page .search-box-form>button{background-color:#fcfcff}#main_category_page .search-box-form>button svg path,#business_category_page .search-box-form>button svg path,#home_category_page .search-box-form>button svg path,#landing_page .search-box-form>button svg path,#file_format_landing_page .search-box-form>button svg path{stroke:#000}#main_category_page .search-box,#business_category_page .search-box,#home_category_page .search-box,#landing_page .search-box,#file_format_landing_page .search-box{gap:0}#main_category_page .search-box>button,#business_category_page .search-box>button,#home_category_page .search-box>button,#landing_page .search-box>button,#file_format_landing_page .search-box>button{background-color:transparent}#main_category_page #aside-search-box .search-box-form>button,#business_category_page #aside-search-box .search-box-form>button,#home_category_page #aside-search-box .search-box-form>button,#landing_page #aside-search-box .search-box-form>button,#file_format_landing_page #aside-search-box .search-box-form>button{background-color:unset}@media (min-width: 768px){#header{padding:0;top:0;display:flex;align-items:center}#header .container-new-header{width:100%}#header .container-new-header .top-header{gap:16px;flex-wrap:unset}#header .container-new-header .top-header .group_search_with_filter{width:100%;margin:0;height:auto}#header .container-new-header .top-header .group_search_with_filter .search-box{order:unset;width:100%;margin:0}#header .container-new-header .top-header .group_search_with_filter .search-box button[aria-label=Search]{width:2.375rem;height:2.375rem}#header .container-new-header .top-header .group_search_with_filter .search-box .drop-down{padding:8px 16px}#header .container-new-header .top-header .group_search_with_filter .search-box button{width:2.375rem;height:2.375rem}}@media (min-width: 1024px){.container-new-header .top-header .group_search_with_filter .search-box .search-box-input{padding:12px 48px}.container-new-header .top-header #search-box>button{display:flex}.container-new-header .top-header #search-box.search-box-new input{padding-left:2.5rem}.search-box{gap:0}.search-box>button{background-color:transparent}.container-new-header{padding-top:0;padding-bottom:0}.container-new-header .top-header .logo .template{width:132.512px;height:22px}.container-new-header .top-header .group_search_with_filter{width:auto;order:unset;flex:1 1 auto;margin:0 15px}.container-new-header #tags-container{display:flex;transition:max-height .5s ease 0s}}#single-popup .popup-overlay{overflow-y:auto;display:none;position:fixed;top:0;left:0;width:100%;height:100%;padding:1rem 0;background:#161720b2}#single-popup .popup-overlay.open{z-index:var(--t-z-modal-backdrop);display:flex;justify-content:center;align-items:stretch}#single-popup .popup-overlay.open .popup-body{position:relative}#single-popup .popup-overlay.open .popup-body .popup-content{overflow:auto}#single-popup .popup-overlay:not(.business-pricing-popup){background:#161720b2}#single-popup .popup-overlay.business-pricing-popup .popup-body{width:100%!important;border-radius:0!important;height:100%!important}#single-popup .popup-overlay.upgrade-popup{z-index:calc(var(--t-z-sidebar) + 100)}#single-popup .popup-overlay .overlay-body{position:absolute;inset:0;width:100%;height:100%}#single-popup .popup-overlay .popup-body{transition:all .3s ease-in-out;z-index:999999;background-color:#fff;border-radius:16px;width:auto;max-width:1375px;margin:auto}#single-popup .popup-overlay .popup-body .icon-close{z-index:3;position:absolute;right:8px;top:7px;cursor:pointer;margin:0}#single-popup .popup-overlay .popup-body .popup-content{max-height:90vh;max-width:95vw;overflow:unset}#single-popup .popup-overlay .popup-body .popup-content::-webkit-scrollbar{display:none}#single-popup .pro-trial-popup{z-index:1999999999!important}#single-popup .pro-trial-popup .popup-body{transition:opacity .3s ease-in-out}#single-popup .subscription-business .popup-content{display:flex;flex-direction:column}#single-popup .subscription-business .left{order:1;display:unset}#single-popup .subscription-business .left .nav-bar{display:none}#single-popup .subscription-business .left.payment-new-left{padding:12px}#single-popup .subscription-business .left.payment-new-left .nav-bar-mobile{position:absolute;top:11px;left:12px;display:flex;align-items:center;gap:12px}#single-popup .subscription-business .left.payment-new-left .nav-bar-mobile img{width:18px;height:18px}#single-popup .subscription-business .left.payment-new-left .nav-bar-mobile span{font-size:13px;line-height:19.5px;font-weight:600}#single-popup .subscription-business .left.payment-new-left .nav-bar{display:none}#single-popup .subscription-business .left #checkout_form{padding:0;min-height:356px;min-width:unset;width:100%}#single-popup .subscription-business .left>div.nav-bar{margin-bottom:24px}#single-popup .subscription-business .left>div.nav-bar span{font-size:16px;font-weight:800;line-height:24px;padding-left:16px}#single-popup .subscription-business .left>div.nav-bar span,#single-popup .subscription-business .left>div.nav-bar img{cursor:pointer}#single-popup .subscription-business .right{order:0;padding:30px 24px 94px;background-color:#e9e7ffb2;display:flex;flex-direction:column;position:relative;gap:32px}#single-popup .subscription-business .right.payment-new-right.right-mobile{order:0;background:none;padding:52px 12px 12px}#single-popup .subscription-business .right .form-option .form-control{margin-bottom:17px}#single-popup .subscription-business .right .form-option .form-control .inner-form{display:flex;gap:4px;align-items:center}#single-popup .subscription-business .right .form-option .form-control .inner-form input{margin:0;width:18px;height:18px}#single-popup .subscription-business .right .form-option .form-control .inner-form input:checked{border:1px solid #1e0dff;color:#1e0dff;position:relative}#single-popup .subscription-business .right .form-option .form-control .inner-form input:checked:before{content:"";width:12px;height:12px;border-radius:50%;background-color:#1e0dff;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%)}#single-popup .subscription-business .right .form-option .form-control .inner-form label{font-size:16px;line-height:24px;font-weight:600}#single-popup .subscription-business .right .form-option .form-control p{font-size:14px;line-height:20px;font-weight:500;margin-top:4px;margin-left:27px}#single-popup .subscription-business .right .benefits{border-top:1px solid #d9d9d9;padding-top:32px}#single-popup .subscription-business .right .benefits ul li{margin-bottom:16px}#single-popup .subscription-business .right .benefits ul li img{margin-right:8px}#single-popup .subscription-business .right .benefits ul li span{font-size:14px;line-height:20px;font-weight:500}#single-popup .subscription-business .right .time-line li{display:grid;column-gap:12px;grid-template-columns:24px minmax(0,1fr)}#single-popup .subscription-business .right .time-line li:nth-child(2),#single-popup .subscription-business .right .time-line li:nth-child(3){margin-top:16px}#single-popup .subscription-business .right .time-line li .title{font-size:14px;line-height:20px;font-weight:600}#single-popup .subscription-business .right .time-line li .sub-title{font-size:12px;line-height:18px;font-weight:400}#single-popup .subscription-business .right .time-line li .icon{width:24px;height:24px;border-radius:100px;display:flex;justify-content:center;align-items:center;border:1px solid #e9eef3;position:relative}#single-popup .subscription-business .right .time-line li .icon img{width:12px;height:12px}#single-popup .subscription-business .right .time-line li .icon.gift{background-color:#1e0dff;border:none}#single-popup .subscription-business .right .time-line li .icon.gift:before{background:#1e0dff;height:80%;z-index:1}#single-popup .subscription-business .right .time-line li .icon.gift:after{content:none}#single-popup .subscription-business .right .time-line li .icon.gift img{animation:gelatine .5s infinite}#single-popup .subscription-business .right .time-line li .icon.bell:after{top:-250%;height:250%}#single-popup .subscription-business .right .time-line li .icon.bell img{animation:ring 4s .7s ease-in-out infinite}#single-popup .subscription-business .right .time-line li .icon.crown:before{content:none}#single-popup .subscription-business .right .time-line li .icon.crown img{animation:bounce 2s ease infinite}#single-popup .subscription-business .right .time-line li .icon:before{content:"";width:4px;height:130%;background:#d3ceff;position:absolute;top:100%;left:50%;right:auto;transform:translate(-50%);-webkit-animation:fillTop 2s forwards 4s ease-in-out;animation:fillTop 2s forwards 4s ease-in-out}#single-popup .subscription-business .right .time-line li .icon:after{content:"";width:4px;background:#d3ceff;position:absolute;top:-100%;height:100%;left:50%;right:auto;transform:translate(-50%);-webkit-animation:fillTop 2s forwards 4s ease-in-out;animation:fillTop 2s forwards 4s ease-in-out}#single-popup .subscription-business .right .global-user{text-align:center;color:#1f2124;margin-top:40px;font-size:14px;font-weight:800;line-height:20px}#single-popup .subscription-business .right .user-section{margin-top:10px;display:grid;column-gap:24px;padding:20px;border-radius:12px;background-color:#fff;grid-template-areas:"avatar name" "avatar from" "avatar quote";grid-template-columns:48px 1fr}#single-popup .subscription-business .right .user-section .avatar{grid-area:avatar;border-radius:100px;width:32px;height:32px}#single-popup .subscription-business .right .user-section .name{grid-area:name;font-size:14px;font-weight:600;line-height:20px}#single-popup .subscription-business .right .user-section .from{grid-area:from;color:#828994;margin-top:4px;font-size:10px;font-weight:500;line-height:14px}#single-popup .subscription-business .right .user-section .quote{grid-area:quote;color:#1f2124;margin-top:8px;font-size:12px;font-weight:400;line-height:18px}#single-popup .subscription-business .right .brands-logo{display:flex;position:absolute;width:100%;left:23px;bottom:22px;overflow-x:auto;height:57px;align-items:center;gap:35px}#single-popup .subscription-business .right .brands-logo::-webkit-scrollbar{display:none}#single-popup .subscription-business .right .brands-logo>*{flex:1 0 auto}#single-popup .subscription-business .right .brands-logo .fade{display:none}#single-popup .subscription-business .sale{display:inline-block;background-color:#f02c00;color:#fff;border-radius:50px;font-size:10px;line-height:15px;font-weight:700;padding:2px 8px}#single-popup .subscription-business .plan-name{font-size:16px;line-height:24px;font-weight:600}#single-popup .subscription-business .plan-sub{font-size:14px;line-height:20px;font-weight:500;margin-top:4px}#single-popup .share-social-popup.open .popup-body{width:auto;position:fixed;width:100vw;bottom:-17px}#single-popup .share-social-popup.open .popup-body .icon-close{top:16px;right:16px}#single-popup .share-social-popup.open .popup-body .popup-content{min-width:100vw}@media (min-width: 1024px){#single-popup .share-social-popup.open .popup-body{position:relative;width:auto;bottom:0}#single-popup .share-social-popup.open .popup-body .icon-close{top:16px;right:16px}#single-popup .share-social-popup.open .popup-body .popup-content{min-width:auto}}@media (min-width: 768px){#single-popup .popup-overlay .popup-body{width:auto}#single-popup .popup-overlay.close-icon-white .icon-close{right:-21px;top:4px;background-image:url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAYAAACNiR0NAAAAAXNSR0IArs4c6QAAALFJREFUOE+9lFESwiAMRHdv1p5MPVl7szjpIBNp0gRH5a/QfSSwLAFARO4AdpK7fs8Oq6eILAC2BnmQVHh5NNitCdYRqPNl6ABT7UrT8muXEtSBHYUcwFloBFNOB1ahV7ATMINmMBcYQdvJpOf81rL1ilONXQ6dEAKDSlMH/A/41Za92/z4Uq6sMW2biiD75zdPL9vVy7IwHIY8TH2WmP+Uh+UsDFKq56Gm9jKb1gba9U+bF6cJ3JSkNQAAAABJRU5ErkJggg==)}#single-popup .popup-overlay.single-product-popup.edit-online .popup-body #button_close{top:24px;right:24px}#single-popup .popup-overlay.single-product-popup .popup-body{top:2%}}@media (min-width: 1024px){#single-popup .popup-overlay.single-product-popup .popup-body{overflow:unset}#single-popup .popup-overlay.single-product-popup .popup-body .popup-content{overflow:auto;max-height:95vh;max-width:97vw}#single-popup .popup-overlay.single-product-popup.edit-online .popup-body .popup-content{max-width:1280px;width:100vw}#single-popup .popup-overlay.business-pricing-popup .popup-body{width:auto!important;border-radius:16px!important;height:auto!important}}@keyframes slide{14.28%{top:0}28.56%{top:-20px}42.84%{top:-40px}57.12%{top:-60px}71.4%{top:-80px}85.68%{top:-100px}to{top:-120px}}@keyframes slideDesktop{14.28%{top:0}28.56%{top:-80px}42.84%{top:-160px}57.12%{top:-240px}71.4%{top:-320px}85.68%{top:-400px}to{top:-480px}}@keyframes skeleton-loading{0%{opacity:1}50%{opacity:.4}to{opacity:1}}@keyframes animationBottomSheet{0%{transform:translateY(100%);opacity:.5}to{transform:translateY(0);opacity:1}}.premium-popup .popup-content,#bottom-sheet .popup-content{display:flex;flex-direction:column}.premium-popup .popup-content .premium-popup-container,#bottom-sheet .popup-content .premium-popup-container{display:flex;height:100%;width:100%}.premium-popup .popup-content .premium-popup-container .premium-popup-heading,#bottom-sheet .popup-content .premium-popup-container .premium-popup-heading{display:none}.premium-popup .nav-bar,#bottom-sheet .nav-bar{display:flex;align-items:center}.premium-popup .left,#bottom-sheet .left{order:1;display:unset}.premium-popup .left.payment-new-left,#bottom-sheet .left.payment-new-left{padding:12px}.premium-popup .left.payment-new-left .nav-bar-mobile,#bottom-sheet .left.payment-new-left .nav-bar-mobile{position:absolute;top:11px;left:12px;display:flex;align-items:center;gap:12px}.premium-popup .left.payment-new-left .nav-bar-mobile img,#bottom-sheet .left.payment-new-left .nav-bar-mobile img{width:18px;height:18px}.premium-popup .left.payment-new-left .nav-bar-mobile span,#bottom-sheet .left.payment-new-left .nav-bar-mobile span{font-size:13px;line-height:19.5px;font-weight:600}.premium-popup .left #checkout_form,#bottom-sheet .left #checkout_form{padding:0;min-height:356px;min-width:unset;width:100%}.premium-popup .left>div.nav-bar,#bottom-sheet .left>div.nav-bar{margin-bottom:24px}.premium-popup .left>div.nav-bar span,#bottom-sheet .left>div.nav-bar span{font-size:16px;font-weight:800;line-height:24px;padding-left:16px}.premium-popup .left>div.nav-bar span,.premium-popup .left>div.nav-bar img,#bottom-sheet .left>div.nav-bar span,#bottom-sheet .left>div.nav-bar img{cursor:pointer}.premium-popup .right,#bottom-sheet .right{order:0;padding:30px 24px 94px;background-color:#e9e7ffb2;display:flex;flex-direction:column;position:relative}.premium-popup .right.payment-new-right.right-mobile,#bottom-sheet .right.payment-new-right.right-mobile{order:0;background:none;padding:52px 12px 12px}.premium-popup .right .time-line li,#bottom-sheet .right .time-line li{display:grid;column-gap:12px;grid-template-columns:24px minmax(0,1fr)}.premium-popup .right .time-line li:nth-child(2),.premium-popup .right .time-line li:nth-child(3),#bottom-sheet .right .time-line li:nth-child(2),#bottom-sheet .right .time-line li:nth-child(3){margin-top:16px}.premium-popup .right .time-line li .title,#bottom-sheet .right .time-line li .title{font-size:14px;line-height:20px;font-weight:600}.premium-popup .right .time-line li .sub-title,#bottom-sheet .right .time-line li .sub-title{font-size:12px;line-height:18px;font-weight:400}.premium-popup .right .time-line li .icon,#bottom-sheet .right .time-line li .icon{width:24px;height:24px;border-radius:100px;display:flex;justify-content:center;align-items:center;border:1px solid #e9eef3;position:relative}.premium-popup .right .time-line li .icon img,#bottom-sheet .right .time-line li .icon img{width:12px;height:12px}.premium-popup .right .time-line li .icon.gift,#bottom-sheet .right .time-line li .icon.gift{background-color:#1e0dff;border:none}.premium-popup .right .time-line li .icon.gift:before,#bottom-sheet .right .time-line li .icon.gift:before{background:#1e0dff;height:80%;z-index:1}.premium-popup .right .time-line li .icon.gift:after,#bottom-sheet .right .time-line li .icon.gift:after{content:none}.premium-popup .right .time-line li .icon.gift img,#bottom-sheet .right .time-line li .icon.gift img{animation:gelatine .5s infinite}.premium-popup .right .time-line li .icon.bell:after,#bottom-sheet .right .time-line li .icon.bell:after{top:-250%;height:250%}.premium-popup .right .time-line li .icon.bell img,#bottom-sheet .right .time-line li .icon.bell img{animation:ring 4s .7s ease-in-out infinite}.premium-popup .right .time-line li .icon.crown:before,#bottom-sheet .right .time-line li .icon.crown:before{content:none}.premium-popup .right .time-line li .icon.crown img,#bottom-sheet .right .time-line li .icon.crown img{animation:bounce 2s ease infinite}.premium-popup .right .time-line li .icon:before,#bottom-sheet .right .time-line li .icon:before{content:"";width:4px;height:130%;background:#d3ceff;position:absolute;top:100%;left:50%;right:auto;transform:translate(-50%);-webkit-animation:fillTop 2s forwards 4s ease-in-out;animation:fillTop 2s forwards 4s ease-in-out}.premium-popup .right .time-line li .icon:after,#bottom-sheet .right .time-line li .icon:after{content:"";width:4px;background:#d3ceff;position:absolute;top:-100%;height:100%;left:50%;right:auto;transform:translate(-50%);-webkit-animation:fillTop 2s forwards 4s ease-in-out;animation:fillTop 2s forwards 4s ease-in-out}.premium-popup .right .global-user,#bottom-sheet .right .global-user{text-align:center;color:#1f2124;margin-top:40px;font-size:14px;font-weight:800;line-height:20px}.premium-popup .right .user-section,#bottom-sheet .right .user-section{margin-top:10px;display:grid;column-gap:24px;padding:20px;border-radius:12px;background-color:#fff;grid-template-areas:"avatar name" "avatar from" "avatar quote";grid-template-columns:48px 1fr}.premium-popup .right .user-section .avatar,#bottom-sheet .right .user-section .avatar{grid-area:avatar;border-radius:100px;width:32px;height:32px}.premium-popup .right .user-section .name,#bottom-sheet .right .user-section .name{grid-area:name;font-size:14px;font-weight:600;line-height:20px}.premium-popup .right .user-section .from,#bottom-sheet .right .user-section .from{grid-area:from;color:#828994;margin-top:4px;font-size:10px;font-weight:500;line-height:14px}.premium-popup .right .user-section .quote,#bottom-sheet .right .user-section .quote{grid-area:quote;color:#1f2124;margin-top:8px;font-size:12px;font-weight:400;line-height:18px}.premium-popup .right .brands-logo,#bottom-sheet .right .brands-logo{display:flex;position:absolute;width:100%;left:23px;bottom:22px;overflow-x:auto;height:57px;align-items:center;gap:35px}.premium-popup .right .brands-logo::-webkit-scrollbar,#bottom-sheet .right .brands-logo::-webkit-scrollbar{display:none}.premium-popup .right .brands-logo>*,#bottom-sheet .right .brands-logo>*{flex:1 0 auto}.premium-popup .right .brands-logo .fade,#bottom-sheet .right .brands-logo .fade{display:none}.premium-popup .plan-name,#bottom-sheet .plan-name{font-size:16px;line-height:24px;font-weight:600}.premium-popup .plan-sub,#bottom-sheet .plan-sub{font-size:14px;line-height:20px;font-weight:500;margin-top:4px}@media (min-width: 1024px){.premium-popup .icon-close,#bottom-sheet .icon-close{position:fixed;top:1rem;right:1rem}.premium-popup .popup-content,#bottom-sheet .popup-content{flex-direction:row}.premium-popup .popup-body .popup-content,#bottom-sheet .popup-body .popup-content{display:flex;width:1000px;height:660px;border-radius:1rem}.premium-popup .popup-body .left,#bottom-sheet .popup-body .left{padding:24px;order:1;grid-template-areas:"title title" "buttons buttons" "info info" "price-container price-info" "benefit benefit";width:510px;overflow-y:scroll;scrollbar-width:none}.premium-popup .popup-body .left.new-pro-left,#bottom-sheet .popup-body .left.new-pro-left{padding:47.5px 48px;grid-template-areas:"title " "benefit" "buttons" "timeline-container"}.premium-popup .popup-body .left.new-pro-left:after,#bottom-sheet .popup-body .left.new-pro-left:after{content:none}.premium-popup .popup-body .left.new-pro-left h1,#bottom-sheet .popup-body .left.new-pro-left h1{font-size:26px;line-height:33.8px;font-weight:700;margin-bottom:24px}.premium-popup .popup-body .left .timeline-container,#bottom-sheet .popup-body .left .timeline-container{margin-top:0;padding:0}.premium-popup .popup-body .right,#bottom-sheet .popup-body .right{width:500px;padding:24px}.premium-popup .popup-body .right.payment-new-right,#bottom-sheet .popup-body .right.payment-new-right{order:2}.premium-popup .popup-body .right .time-line li,#bottom-sheet .popup-body .right .time-line li{display:grid;column-gap:12px;grid-template-columns:24px minmax(0,1fr)}.premium-popup .popup-body .right .time-line li .icon.bell:after,#bottom-sheet .popup-body .right .time-line li .icon.bell:after{top:-130%;height:130%}.premium-popup .popup-body .right .global-user,#bottom-sheet .popup-body .right .global-user{font-size:16px;font-weight:800;line-height:24px}.premium-popup .popup-body .right .user-section,#bottom-sheet .popup-body .right .user-section{padding:24px}.premium-popup .popup-body .right .user-section .avatar,#bottom-sheet .popup-body .right .user-section .avatar{width:48px;height:48px}.premium-popup .popup-body .right .user-section .from,#bottom-sheet .popup-body .right .user-section .from{font-size:12px;font-weight:500;line-height:18px}.premium-popup .popup-body .right .user-section .quote,#bottom-sheet .popup-body .right .user-section .quote{font-size:14px;font-weight:400;line-height:20px}.premium-popup .popup-body .right .brands-logo,#bottom-sheet .popup-body .right .brands-logo{bottom:41px}.premium-popup .container,.premium-popup .container-wrapper,#bottom-sheet .container,#bottom-sheet .container-wrapper{width:100%;flex-direction:row}.premium-popup .container.payment .left.payment-new-left,.premium-popup .container-wrapper.payment .left.payment-new-left,#bottom-sheet .container.payment .left.payment-new-left,#bottom-sheet .container-wrapper.payment .left.payment-new-left{padding:24px 48px}.premium-popup .container:has(.new-pro-left)>.left,.premium-popup .container-wrapper:has(.new-pro-left)>.left,#bottom-sheet .container:has(.new-pro-left)>.left,#bottom-sheet .container-wrapper:has(.new-pro-left)>.left{flex:100%}.premium-popup .container .left,.premium-popup .container .right,.premium-popup .container-wrapper .left,.premium-popup .container-wrapper .right,#bottom-sheet .container .left,#bottom-sheet .container .right,#bottom-sheet .container-wrapper .left,#bottom-sheet .container-wrapper .right{flex:0 0 50%}.premium-popup .container.loaded,.premium-popup .container-wrapper.loaded,#bottom-sheet .container.loaded,#bottom-sheet .container-wrapper.loaded{width:1000px;height:660px;opacity:1}.premium-popup .container .right,.premium-popup .container-wrapper .right,#bottom-sheet .container .right,#bottom-sheet .container-wrapper .right{order:2;display:block}.premium-popup .container .right img,.premium-popup .container-wrapper .right img,#bottom-sheet .container .right img,#bottom-sheet .container-wrapper .right img{border-radius:unset}.premium-popup .container .left,.premium-popup .container-wrapper .left,#bottom-sheet .container .left,#bottom-sheet .container-wrapper .left{padding:75px 50px 26px;order:1;grid-template-areas:"title title" "buttons buttons" "info info" "price-container price-info" "benefit benefit"}.premium-popup .container .left.new-pro-left,.premium-popup .container-wrapper .left.new-pro-left,#bottom-sheet .container .left.new-pro-left,#bottom-sheet .container-wrapper .left.new-pro-left{padding:47.5px 48px;grid-template-areas:"title " "benefit" "buttons" "timeline-container"}.premium-popup .container .left.new-pro-left:after,.premium-popup .container-wrapper .left.new-pro-left:after,#bottom-sheet .container .left.new-pro-left:after,#bottom-sheet .container-wrapper .left.new-pro-left:after{content:none}.premium-popup .container .left.new-pro-left h1,.premium-popup .container-wrapper .left.new-pro-left h1,#bottom-sheet .container .left.new-pro-left h1,#bottom-sheet .container-wrapper .left.new-pro-left h1{font-size:26px;line-height:33.8px;font-weight:700;margin-bottom:24px}.premium-popup .container .left .timeline-container,.premium-popup .container-wrapper .left .timeline-container,#bottom-sheet .container .left .timeline-container,#bottom-sheet .container-wrapper .left .timeline-container{margin-top:0;padding:0}.premium-popup .container .forgot-password,.premium-popup .container-wrapper .forgot-password,#bottom-sheet .container .forgot-password,#bottom-sheet .container-wrapper .forgot-password{margin-top:50px!important}.premium-popup .container .forgot-password .forgot-password__form .forgot-password-input,.premium-popup .container-wrapper .forgot-password .forgot-password__form .forgot-password-input,#bottom-sheet .container .forgot-password .forgot-password__form .forgot-password-input,#bottom-sheet .container-wrapper .forgot-password .forgot-password__form .forgot-password-input,.premium-popup .container .forgot-password .forgot-password__form .forgot-password-input div,.premium-popup .container-wrapper .forgot-password .forgot-password__form .forgot-password-input div,#bottom-sheet .container .forgot-password .forgot-password__form .forgot-password-input div,#bottom-sheet .container-wrapper .forgot-password .forgot-password__form .forgot-password-input div{height:48px}.premium-popup .container .forgot-password .forgot-password__form .forgot-password-input div input,.premium-popup .container-wrapper .forgot-password .forgot-password__form .forgot-password-input div input,#bottom-sheet .container .forgot-password .forgot-password__form .forgot-password-input div input,#bottom-sheet .container-wrapper .forgot-password .forgot-password__form .forgot-password-input div input{height:48px;padding:0 14px}.premium-popup .container .forgot-password .forgot-password__form button,.premium-popup .container-wrapper .forgot-password .forgot-password__form button,#bottom-sheet .container .forgot-password .forgot-password__form button,#bottom-sheet .container-wrapper .forgot-password .forgot-password__form button{height:48px}.premium-popup .container .title,.premium-popup .container-wrapper .title,#bottom-sheet .container .title,#bottom-sheet .container-wrapper .title{grid-area:title;font-style:normal;font-size:26px;font-weight:700;line-height:33.8px}.premium-popup .container .title br,.premium-popup .container-wrapper .title br,#bottom-sheet .container .title br,#bottom-sheet .container-wrapper .title br{content:none;display:block}.premium-popup .container .benefit,.premium-popup .container-wrapper .benefit,#bottom-sheet .container .benefit,#bottom-sheet .container-wrapper .benefit{margin-top:0;padding-bottom:0}.premium-popup .container .benefit ul,.premium-popup .container-wrapper .benefit ul,#bottom-sheet .container .benefit ul,#bottom-sheet .container-wrapper .benefit ul{margin-bottom:unset}.premium-popup .container .benefit ul li,.premium-popup .container-wrapper .benefit ul li,#bottom-sheet .container .benefit ul li,#bottom-sheet .container-wrapper .benefit ul li{gap:12px;margin-bottom:16px}.premium-popup .container .info,.premium-popup .container-wrapper .info,#bottom-sheet .container .info,#bottom-sheet .container-wrapper .info{margin-top:34px;font-size:12px;font-weight:500;line-height:20px}.premium-popup .container .price-container,.premium-popup .container-wrapper .price-container,#bottom-sheet .container .price-container,#bottom-sheet .container-wrapper .price-container{margin-top:6px}.premium-popup .container .price-info,.premium-popup .container-wrapper .price-info,#bottom-sheet .container .price-info,#bottom-sheet .container-wrapper .price-info{display:flex;align-items:center}.premium-popup .container .buttons,.premium-popup .container-wrapper .buttons,#bottom-sheet .container .buttons,#bottom-sheet .container-wrapper .buttons{margin-top:8px;grid-area:buttons}.premium-popup .container .buttons button,.premium-popup .container-wrapper .buttons button,#bottom-sheet .container .buttons button,#bottom-sheet .container-wrapper .buttons button{width:100%;height:48px;font-size:16px;line-height:24px}.premium-popup .container .business-price-info,.premium-popup .container-wrapper .business-price-info,#bottom-sheet .container .business-price-info,#bottom-sheet .container-wrapper .business-price-info{display:flex;flex-direction:column;align-items:flex-end;margin-top:23px;grid-area:price-info;font-size:14px;font-weight:400;line-height:20px;letter-spacing:0px;color:#616a7d}.premium-popup .container .business-price-container,.premium-popup .container-wrapper .business-price-container,#bottom-sheet .container .business-price-container,#bottom-sheet .container-wrapper .business-price-container{margin-top:14px;grid-area:price-container;display:flex;flex-direction:column;gap:4px;justify-content:center}.premium-popup .container .business-price-container .per-month,.premium-popup .container-wrapper .business-price-container .per-month,#bottom-sheet .container .business-price-container .per-month,#bottom-sheet .container-wrapper .business-price-container .per-month{display:block}.premium-popup .container .left-title,.premium-popup .container-wrapper .left-title,#bottom-sheet .container .left-title,#bottom-sheet .container-wrapper .left-title{grid-area:title}.premium-popup .container .left-title h1,.premium-popup .container-wrapper .left-title h1,#bottom-sheet .container .left-title h1,#bottom-sheet .container-wrapper .left-title h1{font-style:normal;font-size:26px;font-weight:700;line-height:33.8px;text-align:left}.premium-popup .container.signin.signin-body,.premium-popup .container-wrapper.signin.signin-body,#bottom-sheet .container.signin.signin-body,#bottom-sheet .container-wrapper.signin.signin-body{width:1010px;height:660px}.premium-popup .container.signin .left,.premium-popup .container-wrapper.signin .left,#bottom-sheet .container.signin .left,#bottom-sheet .container-wrapper.signin .left{padding:24px 50px}.premium-popup .container.signin .left .btn-back,.premium-popup .container-wrapper.signin .left .btn-back,#bottom-sheet .container.signin .left .btn-back,#bottom-sheet .container-wrapper.signin .left .btn-back{margin-bottom:24px;position:relative}.premium-popup .container.signin .left .btn-back>img,.premium-popup .container-wrapper.signin .left .btn-back>img,#bottom-sheet .container.signin .left .btn-back>img,#bottom-sheet .container-wrapper.signin .left .btn-back>img{position:absolute;left:-24px;top:50%;transform:translateY(-50%)}.premium-popup .container.signin .left .btn-back span,.premium-popup .container-wrapper.signin .left .btn-back span,#bottom-sheet .container.signin .left .btn-back span,#bottom-sheet .container-wrapper.signin .left .btn-back span{font-size:16px;line-height:24px;font-weight:600;margin-left:5px}.premium-popup .container.signin .left>div:not(.btn-back),.premium-popup .container-wrapper.signin .left>div:not(.btn-back),#bottom-sheet .container.signin .left>div:not(.btn-back),#bottom-sheet .container-wrapper.signin .left>div:not(.btn-back){width:100%}.premium-popup .container.signin .left>div:not(.btn-back) button,.premium-popup .container-wrapper.signin .left>div:not(.btn-back) button,#bottom-sheet .container.signin .left>div:not(.btn-back) button,#bottom-sheet .container-wrapper.signin .left>div:not(.btn-back) button{gap:8px}.premium-popup .container.signin .left>div:not(.btn-back) button span img,.premium-popup .container-wrapper.signin .left>div:not(.btn-back) button span img,#bottom-sheet .container.signin .left>div:not(.btn-back) button span img,#bottom-sheet .container-wrapper.signin .left>div:not(.btn-back) button span img{width:20px;height:20px}.premium-popup .container.signin .left>h3,.premium-popup .container-wrapper.signin .left>h3,#bottom-sheet .container.signin .left>h3,#bottom-sheet .container-wrapper.signin .left>h3{margin-bottom:24px;font-size:16px;line-height:26px}.premium-popup .container.signin .left>div,.premium-popup .container-wrapper.signin .left>div,#bottom-sheet .container.signin .left>div,#bottom-sheet .container-wrapper.signin .left>div{width:310px}.premium-popup .container.signin .left>div .form .form-content>div:nth-child(2),.premium-popup .container-wrapper.signin .left>div .form .form-content>div:nth-child(2),#bottom-sheet .container.signin .left>div .form .form-content>div:nth-child(2),#bottom-sheet .container-wrapper.signin .left>div .form .form-content>div:nth-child(2){margin-bottom:36px}.premium-popup .container.signin .left>div .form .form-content>div:nth-child(3),.premium-popup .container-wrapper.signin .left>div .form .form-content>div:nth-child(3),#bottom-sheet .container.signin .left>div .form .form-content>div:nth-child(3),#bottom-sheet .container-wrapper.signin .left>div .form .form-content>div:nth-child(3){margin-bottom:50px}.premium-popup .container.signin .left>div .form .form-content>p,.premium-popup .container-wrapper.signin .left>div .form .form-content>p,#bottom-sheet .container.signin .left>div .form .form-content>p,#bottom-sheet .container-wrapper.signin .left>div .form .form-content>p{font-family:unset}.premium-popup .container.payment .left,.premium-popup .container-wrapper.payment .left,#bottom-sheet .container.payment .left,#bottom-sheet .container-wrapper.payment .left{width:510px;height:660px}.premium-popup .container.payment .right,.premium-popup .container-wrapper.payment .right,#bottom-sheet .container.payment .right,#bottom-sheet .container-wrapper.payment .right{width:500px;padding:24px}.premium-popup .container.payment .right.payment-new-right,.premium-popup .container-wrapper.payment .right.payment-new-right,#bottom-sheet .container.payment .right.payment-new-right,#bottom-sheet .container-wrapper.payment .right.payment-new-right{order:2}.premium-popup .container.payment .right .time-line li,.premium-popup .container-wrapper.payment .right .time-line li,#bottom-sheet .container.payment .right .time-line li,#bottom-sheet .container-wrapper.payment .right .time-line li{display:grid;column-gap:12px;grid-template-columns:24px minmax(0,1fr)}.premium-popup .container.payment .right .time-line li .icon.bell:after,.premium-popup .container-wrapper.payment .right .time-line li .icon.bell:after,#bottom-sheet .container.payment .right .time-line li .icon.bell:after,#bottom-sheet .container-wrapper.payment .right .time-line li .icon.bell:after{top:-130%;height:130%}.premium-popup .container.payment .right .global-user,.premium-popup .container-wrapper.payment .right .global-user,#bottom-sheet .container.payment .right .global-user,#bottom-sheet .container-wrapper.payment .right .global-user{font-size:16px;font-weight:800;line-height:24px}.premium-popup .container.payment .right .user-section,.premium-popup .container-wrapper.payment .right .user-section,#bottom-sheet .container.payment .right .user-section,#bottom-sheet .container-wrapper.payment .right .user-section{padding:24px}.premium-popup .container.payment .right .user-section .avatar,.premium-popup .container-wrapper.payment .right .user-section .avatar,#bottom-sheet .container.payment .right .user-section .avatar,#bottom-sheet .container-wrapper.payment .right .user-section .avatar{width:48px;height:48px}.premium-popup .container.payment .right .user-section .from,.premium-popup .container-wrapper.payment .right .user-section .from,#bottom-sheet .container.payment .right .user-section .from,#bottom-sheet .container-wrapper.payment .right .user-section .from{font-size:12px;font-weight:500;line-height:18px}.premium-popup .container.payment .right .user-section .quote,.premium-popup .container-wrapper.payment .right .user-section .quote,#bottom-sheet .container.payment .right .user-section .quote,#bottom-sheet .container-wrapper.payment .right .user-section .quote{font-size:14px;font-weight:400;line-height:20px}.premium-popup .container.payment .right .brands-logo,.premium-popup .container-wrapper.payment .right .brands-logo,#bottom-sheet .container.payment .right .brands-logo,#bottom-sheet .container-wrapper.payment .right .brands-logo{bottom:41px}}@media (max-width: 479px){#bottom-sheet .premium-popup-container{display:flex;height:fit-content;width:100%;position:absolute;max-height:90dvh;bottom:0;background-color:#fff;flex-direction:column;border-radius:16px 16px 0 0;overflow:hidden;animation:animationBottomSheet .3s ease-in-out}#bottom-sheet .premium-popup-container .premium-popup-heading{display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-bottom:1px solid #cfd6dd}#bottom-sheet .premium-popup-container .premium-popup-heading .title{color:var(--Neutral-900, #1f2124);font-size:13px;font-style:normal;font-weight:600;line-height:150%}#bottom-sheet .premium-popup-container .left{padding:0;order:1}#bottom-sheet .premium-popup-container .left #payment_form{padding:0}#bottom-sheet .premium-popup-container .left #payment_form #checkout_form{padding:unset;width:100%;min-width:unset}#bottom-sheet .premium-popup-container .left #payment_form #checkout_form .StripeElement{padding:0 16px;min-height:264px;max-height:344px;overflow-y:auto;overflow-x:hidden}#bottom-sheet .premium-popup-container .left #payment_form #checkout_form .StripeElement .p-LinkAutofillPrompt{padding-top:0!important}#bottom-sheet .premium-popup-container .left #payment_form #checkout_form .payment-form-actions{padding:16px;position:sticky;bottom:0;background-color:#fff}#bottom-sheet .premium-popup-container .left #payment_form #checkout_form .payment-form-actions #checkout_submit{margin-top:0}#bottom-sheet .premium-popup-container .right.payment-new-right.right-mobile{padding:16px;order:0;background-color:#fff}}.pricing-popup{display:grid}@media (min-width: 64rem){.pricing-popup{grid-template-columns:1fr auto;min-height:580px}}.pricing-popup hr{border:0;border-bottom:1px solid var(--color-neutral-300)}.pricing-popup .pricing-info{flex-direction:column;gap:24px;border-left:1px solid var(--color-neutral-300)}.pricing-popup ul.benefits li{margin-bottom:16px}.pricing-popup ul.benefits li img{margin-right:8px}.pricing-popup ul.benefits li span{font-size:14px;line-height:20px;font-weight:500}.pricing-popup .sale{display:inline-block;background-color:var(--color-danger-500);color:#fff;border-radius:50px;font-size:10px;line-height:15px;font-weight:700;padding:2px 8px;vertical-align:text-top}.pricing-popup .form-option{gap:.5rem}.pricing-popup .form-option .form-option-item .inner-form{display:flex;gap:4px;align-items:center}.pricing-popup .form-option .form-option-item .inner-form input{appearance:none;margin:0;width:1rem;height:1rem;border-radius:50%;border:1px solid var(--color-neutral-500)}.pricing-popup .form-option .form-option-item .inner-form input:checked{border:1px solid var(--color-primary-500);position:relative}.pricing-popup .form-option .form-option-item .inner-form input:checked:before{content:"";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:.5rem;height:.5rem;border-radius:50%;background-color:var(--color-primary-500)}.pricing-popup .form-option .form-option-item .inner-form label{font-size:16px;line-height:24px;font-weight:600}.pricing-popup .form-option .form-option-item p.total-price-info{font-size:14px;line-height:20px;margin-left:20px}.pricing-popup .form-option.no-input .inner-form>input{display:none}.pricing-popup .form-option.no-input .inner-form+p{margin-left:0}.pricing-popup .pricing-popup-title{white-space:nowrap}#premium-popup .bottom-sheet-header span{text-align:center}.base__icon__svg.hidden{display:none}.base__icon__svg.w-12{width:12px;height:12px}.base__icon__svg.w-14{width:14px;height:14px}.base__icon__svg.w-16{width:16px;height:16px}.base__icon__svg.w-20{width:20px;height:20px}.base__icon__svg.w-24{width:24px;height:24px}.base__icon__svg.w-32{width:32px;height:32px}.base__icon__svg.w-36{width:36px;height:36px}.base__icon__svg.w-48{width:48px;height:48px}.base__icon__svg.mr-0{margin-right:0}.base__icon__svg.mr-1{margin-right:4px}.base__icon__svg.mr-2{margin-right:8px}.base__icon__svg.mr-3{margin-right:12px}.base__icon__svg.mr-4{margin-right:16px}.base__icon__svg.icon__trial{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTIiIHZpZXdCb3g9IjAgMCAxNiAxMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTE0LjAwNjkgMTAuNTMyN0wxNS4xMTMxIDQuMDg3NzRDMTUuMTYyIDMuODA1ODQgMTUuMDQ4IDMuNTE5ODcgMTQuODIgMy4zNDc4OUMxNC41OSAzLjE3NDg4IDE0LjI4NDcgMy4xNDc0MSAxNC4wMjczIDMuMjcyNThMMTEuMDgyMSA0LjcwNjQ4TDguNjY4MjEgMC4zNjQwNzJDOC4zOTk1NSAtMC4xMjEzNTcgNy42MDI3MSAtMC4xMjEzNTcgNy4zMzQwNSAwLjM2NDA3Mkw0LjkyMDEzIDQuNzA2NDhMMS45NzQ5OCAzLjI3MjU4QzEuNzE2NSAzLjE0NzQxIDEuNDEyMjEgMy4xNzQ4OCAxLjE4MjIyIDMuMzQ3ODlDMC45NTMyNDIgMy41MTk4NyAwLjgzOTI2MyAzLjgwNTg0IDAuODg4MTExIDQuMDg3NzRMMS45OTQzMiAxMC41MzI3QzIuMDU3NDIgMTAuODk5IDIuMzc0OTMgMTEuMTY2NyAyLjc0NjM4IDExLjE2NjdIMTMuMjU0OUMxMy42MjYzIDExLjE2NjcgMTMuOTQzOCAxMC44OTkgMTQuMDA2OSAxMC41MzI3WiIgZmlsbD0id2hpdGUiLz4KPC9zdmc+Cg==)}.base__icon__svg.icon__pricing{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzE0ODFfMTUwNzgpIj4KPHBhdGggZD0iTTEwIDBDNC40ODU4MyAwIDAgNC40ODU4MyAwIDEwQzAgMTUuNTE0MiA0LjQ4NTgzIDIwIDEwIDIwQzE1LjUxNDIgMjAgMjAgMTUuNTE0MiAyMCAxMEMyMCA0LjQ4NTgzIDE1LjUxNDIgMCAxMCAwWk0xNS44MjQyIDguMzdMMTQuOTE4MyAxMy42NDc1QzE0Ljg2NjcgMTMuOTQ3NSAxNC42MDY3IDE0LjE2NjcgMTQuMzAyNSAxNC4xNjY3SDUuNjk3NUM1LjM5MzMzIDE0LjE2NjcgNS4xMzMzMyAxMy45NDc1IDUuMDgxNjcgMTMuNjQ3NUw0LjE3NTgzIDguMzdDNC4xMzU4MyA4LjEzOTE3IDQuMjI5MTcgNy45MDUgNC40MTY2NyA3Ljc2NDE3QzQuNjA1IDcuNjIyNSA0Ljg1NDE3IDcuNiA1LjA2NTgzIDcuNzAyNUw3LjQ3NzUgOC44NzY2N0w5LjQ1NDE3IDUuMzIwODNDOS42NzQxNyA0LjkyMzMzIDEwLjMyNjcgNC45MjMzMyAxMC41NDY3IDUuMzIwODNMMTIuNTIzMyA4Ljg3NjY3TDE0LjkzNSA3LjcwMjVDMTUuMTQ1OCA3LjYgMTUuMzk1OCA3LjYyMjUgMTUuNTg0MiA3Ljc2NDE3QzE1Ljc3MDggNy45MDUgMTUuODY0MiA4LjEzOTE3IDE1LjgyNDIgOC4zN1oiIGZpbGw9IndoaXRlIi8+CjwvZz4KPGRlZnM+CjxjbGlwUGF0aCBpZD0iY2xpcDBfMTQ4MV8xNTA3OCI+CjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0id2hpdGUiLz4KPC9jbGlwUGF0aD4KPC9kZWZzPgo8L3N2Zz4K)}.base__icon__svg.icon__user{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEwIDRDOS4zNDA3MyA0IDguNjk2MjYgNC4xOTU1IDguMTQ4MSA0LjU2MTc3QzcuNTk5OTQgNC45MjgwNCA3LjE3MjY5IDUuNDQ4NjMgNi45MjA0IDYuMDU3NzJDNi42NjgxMSA2LjY2NjgxIDYuNjAyMSA3LjMzNzAzIDYuNzMwNzIgNy45ODM2M0M2Ljg1OTMzIDguNjMwMjQgNy4xNzY4IDkuMjI0MTggNy42NDI5OCA5LjY5MDM2QzguMTA5MTUgMTAuMTU2NSA4LjcwMzEgMTAuNDc0IDkuMzQ5NyAxMC42MDI2QzkuOTk2MyAxMC43MzEyIDEwLjY2NjUgMTAuNjY1MiAxMS4yNzU2IDEwLjQxMjlDMTEuODg0NyAxMC4xNjA2IDEyLjQwNTMgOS43MzM0IDEyLjc3MTYgOS4xODUyM0MxMy4xMzc4IDguNjM3MDcgMTMuMzMzMyA3Ljk5MjYgMTMuMzMzMyA3LjMzMzMzQzEzLjMzMzMgNi40NDkyOCAxMi45ODIxIDUuNjAxNDMgMTIuMzU3IDQuOTc2MzFDMTEuNzMxOSA0LjM1MTE5IDEwLjg4NDEgNCAxMCA0Wk0xMCA5LjMzMzMzQzkuNjA0NDQgOS4zMzMzMyA5LjIxNzc2IDkuMjE2MDMgOC44ODg4NiA4Ljk5NjI3QzguNTU5OTYgOC43NzY1MSA4LjMwMzYyIDguNDY0MTUgOC4xNTIyNCA4LjA5ODdDOC4wMDA4NyA3LjczMzI1IDcuOTYxMjYgNy4zMzExMSA4LjAzODQzIDYuOTQzMTVDOC4xMTU2IDYuNTU1MTkgOC4zMDYwOCA2LjE5ODgyIDguNTg1NzkgNS45MTkxMkM4Ljg2NTQ5IDUuNjM5NDEgOS4yMjE4NiA1LjQ0ODkzIDkuNjA5ODIgNS4zNzE3NkM5Ljk5Nzc4IDUuMjk0NTkgMTAuMzk5OSA1LjMzNDIgMTAuNzY1NCA1LjQ4NTU3QzExLjEzMDggNS42MzY5NSAxMS40NDMyIDUuODkzMjkgMTEuNjYyOSA2LjIyMjE5QzExLjg4MjcgNi41NTEwOSAxMiA2LjkzNzc3IDEyIDcuMzMzMzNDMTIgNy44NjM3NyAxMS43ODkzIDguMzcyNDcgMTEuNDE0MiA4Ljc0NzU1QzExLjAzOTEgOS4xMjI2MiAxMC41MzA0IDkuMzMzMzMgMTAgOS4zMzMzM1pNMTYgMTYuNjY2N1YxNkMxNiAxNC43NjIzIDE1LjUwODMgMTMuNTc1MyAxNC42MzMyIDEyLjcwMDJDMTMuNzU4IDExLjgyNSAxMi41NzEgMTEuMzMzMyAxMS4zMzMzIDExLjMzMzNIOC42NjY2N0M3LjQyODk5IDExLjMzMzMgNi4yNDIgMTEuODI1IDUuMzY2ODMgMTIuNzAwMkM0LjQ5MTY3IDEzLjU3NTMgNCAxNC43NjIzIDQgMTZWMTYuNjY2N0g1LjMzMzMzVjE2QzUuMzMzMzMgMTUuMTE1OSA1LjY4NDUyIDE0LjI2ODEgNi4zMDk2NCAxMy42NDNDNi45MzQ3NyAxMy4wMTc5IDcuNzgyNjEgMTIuNjY2NyA4LjY2NjY3IDEyLjY2NjdIMTEuMzMzM0MxMi4yMTc0IDEyLjY2NjcgMTMuMDY1MiAxMy4wMTc5IDEzLjY5MDQgMTMuNjQzQzE0LjMxNTUgMTQuMjY4MSAxNC42NjY3IDE1LjExNTkgMTQuNjY2NyAxNlYxNi42NjY3SDE2WiIgZmlsbD0iIzE2MTcyMCIvPgo8L3N2Zz4K)}.base__icon__svg.icon__arrow__left{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICAgIDxwYXRoIGQ9Im05LjMzIDEyIC45MzctLjkzOEw3LjIwNyA4bDMuMDYtMy4wNjNMOS4zMyA0IDUuMzMzIDh6IiBmaWxsPSIjMjIyQjQ1IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiLz4KPC9zdmc+Cg==);transform:rotate(180deg)}.base__icon__svg.icon__arrow__next__page{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjUiIHZpZXdCb3g9IjAgMCAyNCAyNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTE3LjI1IDkuNUwyMSAxMy4yNU0yMSAxMy4yNUwxNy4yNSAxN00yMSAxMy4yNUgzIiBzdHJva2U9IndoaXRlIiBzdHJva2Utd2lkdGg9IjEuNSIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=)}.base__icon__svg.logo__home__favicon{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjIyIiB2aWV3Qm94PSIwIDAgMTUwIDIyIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8ZyBjbGlwLXBhdGg9InVybCgjY2xpcDBfMTQ4MV8xNTA0OSkiPgo8cGF0aCBkPSJNMTQuNzg0MSAwLjc3NDkwMkg1LjY2NTkzQzIuNTM2NzIgMC43NzQ5MDIgMCAzLjMxMjE5IDAgNi40NDIwOVYxNS41NjIzQzAgMTguNjkyMiAyLjUzNjcyIDIxLjIyOTQgNS42NjU5MyAyMS4yMjk0SDE0Ljc4NDFDMTcuOTEzMyAyMS4yMjk0IDIwLjQ1IDE4LjY5MjIgMjAuNDUgMTUuNTYyM1Y2LjQ0MjA5QzIwLjQ1IDMuMzEyMTkgMTcuOTEzMyAwLjc3NDkwMiAxNC43ODQxIDAuNzc0OTAyWiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNOC41NTA4NiA3Ljg1ODY0SDUuMDg3ODlWNS4wOTM3NUgxNS4zODAyVjcuODYwNzRIMTEuODk2M1YxNi45NzY3SDguNTUwODZWNy44NTg2NFoiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0zMi4yODk1IDcuMjMwM1YxNi42Nzg4SDI5LjQxNTNWNy4yMzAzSDI2LjA0ODhWNC43NzU4OEgzNS42NTI4VjcuMjMwM0gzMi4yODk1WiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNMzYuOTcwNyAxNi42Nzg4VjQuNzc1ODhINDQuOTc3NVY3LjE5NjczSDM5Ljc0MTFWOS40NDk3N0g0NC42ODU4VjExLjc1NzNIMzkuNzQxMVYxNC4yMjg1SDQ1LjI3NDVWMTYuNjgzTDM2Ljk3MDcgMTYuNjc4OFoiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTU3Ljk3NSAxNi42Nzg4TDU4LjA0MjIgOC4yNTYxMkg1Ny45OTE4TDU0Ljg5NjEgMTYuNjc4OEg1Mi44NzgxTDQ5Ljg2NzUgOC4yNTYxMkg0OS44MTcxTDQ5Ljg4NDIgMTYuNjc4OEg0Ny4xNzU4VjQuNzc1ODhINTEuMjY4NEw1My45OCAxMi40MDg3SDU0LjA0NzFMNTYuNjQwMiA0Ljc3NTg4SDYwLjgwMVYxNi42Nzg4SDU3Ljk3NVoiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTcyLjI3MDMgOC40NDA2N0M3Mi4yNzAzIDkuMTM1NzQgNzIuMTQxNiA5LjcyMTM3IDcxLjg4NDIgMTAuMTk3NkM3MS42MzczIDEwLjY2MjUgNzEuMjc4OSAxMS4wNTkgNzAuODQxMSAxMS4zNTE0QzcwLjM3ODggMTEuNjUzNSA2OS44NjU4IDExLjg2OTggNjkuMzI2OCAxMS45OTAxQzY4Ljc0MTkgMTIuMTI1OSA2OC4xNDMzIDEyLjE5MzUgNjcuNTQyOSAxMi4xOTE1SDY2LjExNDZWMTYuNjgwOEg2My4yMzgzVjQuNzc1ODJINjcuNjEyMUM2OC4yMjU3IDQuNzcxNjYgNjguODM3OCA0LjgzNjQgNjkuNDM3IDQuOTY4ODJDNjkuOTY1MSA1LjA4MTc4IDcwLjQ2NzQgNS4yOTI3NiA3MC45MTc3IDUuNTkwODJDNzEuMzM5NiA1Ljg3NjM4IDcxLjY4MjUgNi4yNjM4OCA3MS45MTQ2IDYuNzE3MzNDNzIuMTUxNyA3LjE4MzA0IDcyLjI3MDMgNy43NTc0OSA3Mi4yNzAzIDguNDQwNjdaTTY5LjM5NCA4LjQ1NzQ1QzY5LjQwNDEgOC4yMTY1MiA2OS4zNDU5IDcuOTc3NjQgNjkuMjI2MSA3Ljc2ODMzQzY5LjExNSA3LjU5MDI2IDY4Ljk1ODEgNy40NDUzNSA2OC43NzE3IDcuMzQ4NzdDNjguNTY5MyA3LjI0NDM4IDY4LjM1MDEgNy4xNzYyMSA2OC4xMjQyIDcuMTQ3MzhDNjcuODc2MyA3LjExMzM1IDY3LjYyNjMgNy4wOTY1MiA2Ny4zNzYgNy4wOTcwM0g2Ni4xMTY3VjkuOTAzODhINjcuMzI3N0M2Ny41ODcgOS45MDQ4OSA2Ny44NDU5IDkuODgyNDIgNjguMTAxMSA5LjgzNjc1QzY4LjMzNDQgOS43OTcyNSA2OC41NTkyIDkuNzE3NzcgNjguNzY1NCA5LjYwMThDNjguOTU1NCA5LjQ5NTQxIDY5LjExNDggOS4zNDE4OCA2OS4yMjgyIDkuMTU2MDJDNjkuMzQ3NSA4Ljk0MzA5IDY5LjQwNTYgOC43MDEzMyA2OS4zOTYxIDguNDU3NDVINjkuMzk0WiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNOTEuNDk3NyAxNi42Nzg4TDkwLjU3MzIgMTQuMzQxOEg4NS45NjQzTDg1LjA4OTIgMTYuNjc4OEg4MS45NjA5TDg2Ljk1NzEgNC43NzU4OEg4OS43NDg0TDk0LjY5NDIgMTYuNjc4OEg5MS40OTc3Wk04OC4zMDI0IDcuOTU2MTRMODYuNzg4MSAxMi4wNDY4SDg5Ljc4Mkw4OC4zMDI0IDcuOTU2MTRaIiBmaWxsPSIjMTYxNzIwIi8+CjxwYXRoIGQ9Ik05OS43NzQ5IDcuMjMwM1YxNi42Nzg4SDk2Ljg5ODZWNy4yMzAzSDkzLjUzMzJWNC43NzU4OEgxMDMuMTM4VjcuMjMwM0g5OS43NzQ5WiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNMTA0LjQ0NSAxNi42Nzg4VjQuNzc1ODhIMTEyLjQ1MlY3LjE5NjczSDEwNy4yMjFWOS40NDk3N0gxMTIuMTY2VjExLjc1NzNIMTA3LjIyMVYxNC4yMjg1SDExMi43NTRWMTYuNjgzTDEwNC40NDUgMTYuNjc4OFoiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTExNi41MjYgMTUuODcyMkMxMTYuNTI2IDE2LjEwNjUgMTE2LjQzNSAxNi4zMzE4IDExNi4yNzQgMTYuNTAxNUMxMTYuMTg5IDE2LjU4OTEgMTE2LjA4NyAxNi42NTg3IDExNS45NzQgMTYuNzA2M0MxMTUuODYxIDE2Ljc1MzggMTE1Ljc0IDE2Ljc3ODMgMTE1LjYxOCAxNi43NzgzQzExNS40OTYgMTYuNzc4MyAxMTUuMzc1IDE2Ljc1MzggMTE1LjI2MiAxNi43MDYzQzExNS4xNSAxNi42NTg3IDExNS4wNDggMTYuNTg5MSAxMTQuOTYzIDE2LjUwMTVDMTE0LjgwMSAxNi4zMzE4IDExNC43MTEgMTYuMTA2NSAxMTQuNzExIDE1Ljg3MjJDMTE0LjcxMSAxNS42Mzc4IDExNC44MDEgMTUuNDEyNSAxMTQuOTYzIDE1LjI0MjhDMTE1LjA0OCAxNS4xNTUgMTE1LjE1IDE1LjA4NTEgMTE1LjI2MiAxNS4wMzc0QzExNS4zNzUgMTQuOTg5NyAxMTUuNDk2IDE0Ljk2NTEgMTE1LjYxOCAxNC45NjUxQzExNS43NDEgMTQuOTY1MSAxMTUuODYyIDE0Ljk4OTcgMTE1Ljk3NCAxNS4wMzc0QzExNi4wODcgMTUuMDg1MSAxMTYuMTg5IDE1LjE1NSAxMTYuMjc0IDE1LjI0MjhDMTE2LjQzNiAxNS40MTI0IDExNi41MjYgMTUuNjM3OCAxMTYuNTI2IDE1Ljg3MjJaIiBmaWxsPSIjMTYxNzIwIi8+CjxwYXRoIGQ9Ik0xMjcuODMxIDE0LjkxMzVIMTI3Ljg2NFY0Ljc3NTg4SDEyOS4wNzVWMTYuNjc4OEgxMjcuNTYxTDEyMC42MzUgNi40Mzk0M0gxMjAuNjAyVjE2LjY3ODhIMTE5LjM5MVY0Ljc3NTg4SDEyMC45MDVMMTI3LjgzMSAxNC45MTM1WiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNMTMzLjQ0NyAxNS42MDI2SDEzOS44MjJWMTYuNjc4OEgxMzIuMjM2VjQuNzc1ODhIMTM5LjYyMVY1Ljg1MUgxMzMuNDQ3VjkuOTQxN0gxMzkuMjE5VjExLjAxNjhIMTMzLjQ0N1YxNS42MDI2WiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNMTQ2LjAxMyAxNi42Nzg4SDE0NC44MDJWNS44NTFIMTQwLjgxNFY0Ljc3NTg4SDE0OS45OTlWNS44NTFIMTQ2LjAxMUwxNDYuMDEzIDE2LjY3ODhaIiBmaWxsPSIjMTYxNzIwIi8+CjxwYXRoIGQ9Ik03Ni44OTcxIDE0LjE3M1Y0Ljc3NDlINzQuMDAzOVYxNi42Nzg4SDgwLjE2OEw4MS4yMTk1IDE0LjE3M0g3Ni44OTcxWiIgZmlsbD0iIzE2MTcyMCIvPgo8L2c+CjxkZWZzPgo8Y2xpcFBhdGggaWQ9ImNsaXAwXzE0ODFfMTUwNDkiPgo8cmVjdCB3aWR0aD0iMTUwIiBoZWlnaHQ9IjIwLjQ1IiBmaWxsPSJ3aGl0ZSIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoMCAwLjc3NDkwMikiLz4KPC9jbGlwUGF0aD4KPC9kZWZzPgo8L3N2Zz4K);width:150px;height:21px}@media (max-width: 480px){.base__icon__svg.logo__home__favicon{width:140px;height:20px}}.base__icon__svg.icon__home{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjA2IiBoZWlnaHQ9IjIwIiB2aWV3Qm94PSIwIDAgMjA2IDIwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8cGF0aCBkPSJNMTAuMzYyNyA0LjA5MTkyVjE5LjgzNDdINS41ODk5NlY0LjA5MTkySDBWMC4wMDI0NDE0MUgxNS45NDc0VjQuMDkxOTJIMTAuMzYyN1oiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTE4LjEzNjcgMTkuODM0MlYwLjAwMTk1MzEySDMxLjQzMlY0LjAzNTVIMjIuNzM2OVY3Ljc4OTQ0SDMwLjk0NzZWMTEuNjM0MkgyMi43MzY5VjE1Ljc1MTdIMzEuOTI1MlYxOS44NDEyTDE4LjEzNjcgMTkuODM0MloiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTUzLjAxNDIgMTkuODM0Mkw1My4xMjU3IDUuODAwNjJINTMuMDQyMUw0Ny45MDE3IDE5LjgzNDJINDQuNTUwOEwzOS41NTE2IDUuODAwNjJIMzkuNDY3OUwzOS41Nzk0IDE5LjgzNDJIMzUuMDgyVjAuMDAxOTUzMTJINDEuODc3OEw0Ni4zODA1IDEyLjcxOTVINDYuNDkyTDUwLjc5NzcgMC4wMDE5NTMxMkg1Ny43MDY4VjE5LjgzNDJINTMuMDE0MloiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTc2Ljc1MzYgNi4xMDc3OUM3Ni43NTM2IDcuMjY1ODkgNzYuNTM5OSA4LjI0MTY1IDc2LjExMjQgOS4wMzUwOEM3NS43MDI1IDkuODA5NzYgNzUuMTA3NCAxMC40NzAzIDc0LjM4MDMgMTAuOTU3NUM3My42MTI3IDExLjQ2MDggNzIuNzYxIDExLjgyMTQgNzEuODY1OSAxMi4wMjE4QzcwLjg5NDcgMTIuMjQ4MSA2OS45MDA3IDEyLjM2MDcgNjguOTAzNiAxMi4zNTczSDY2LjUzMjFWMTkuODM3Mkg2MS43NTU5VjAuMDAxNTM1MDJINjkuMDE4NkM3MC4wMzc1IC0wLjAwNTQwMDY2IDcxLjA1NCAwLjEwMjQ2NiA3Mi4wNDg5IDAuMzIzMTAzQzcyLjkyNTggMC41MTEzMDQgNzMuNzU5OCAwLjg2MjgzMyA3NC41MDc1IDEuMzU5NDVDNzUuMjA4MiAxLjgzNTI1IDc1Ljc3NzYgMi40ODA4OCA3Ni4xNjI5IDMuMjM2NDJDNzYuNTU2NyA0LjAxMjM3IDc2Ljc1MzYgNC45Njk0OSA3Ni43NTM2IDYuMTA3NzlaTTcxLjk3NzQgNi4xMzU3NUM3MS45OTQyIDUuNzM0MzIgNzEuODk3NiA1LjMzNjI5IDcxLjY5ODYgNC45ODc1NUM3MS41MTQyIDQuNjkwODcgNzEuMjUzNiA0LjQ0OTQxIDcwLjk0NDEgNC4yODg1QzcwLjYwOCA0LjExNDU2IDcwLjI0NDEgNC4wMDA5OSA2OS44NjkgMy45NTI5NUM2OS40NTczIDMuODk2MjQgNjkuMDQyMSAzLjg2ODIxIDY4LjYyNjYgMy44NjkwNkg2Ni41MzU2VjguNTQ1NzVINjguNTQ2NEM2OC45NzcgOC41NDc0MyA2OS40MDY4IDguNTA5OTkgNjkuODMwNiA4LjQzMzg5QzcwLjIxOCA4LjM2ODA4IDcwLjU5MTIgOC4yMzU2NCA3MC45MzM2IDguMDQyNDNDNzEuMjQ5MiA3Ljg2NTE2IDcxLjUxMzggNy42MDkzNiA3MS43MDIxIDcuMjk5NjhDNzEuOTAwMiA2Ljk0NDkgNzEuOTk2NyA2LjU0MjA4IDcxLjk4MDkgNi4xMzU3NUg3MS45Nzc0WiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNMTA4LjY4IDE5LjgzNDJMMTA3LjE0NSAxNS45NDA0SDk5LjQ5MTRMOTguMDM4MiAxOS44MzQySDkyLjg0MzhMMTAxLjE0IDAuMDAxOTUzMTJIMTA1Ljc3NUwxMTMuOTg3IDE5LjgzNDJIMTA4LjY4Wk0xMDMuMzc0IDUuMzAwOEwxMDAuODU5IDEyLjExNjZIMTA1LjgzMUwxMDMuMzc0IDUuMzAwOFoiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTEyMi40MjEgNC4wOTE0M1YxOS44MzQySDExNy42NDVWNC4wOTE0M0gxMTIuMDU3VjAuMDAxOTUzMTJIMTI4LjAwNlY0LjA5MTQzSDEyMi40MjFaIiBmaWxsPSIjMTYxNzIwIi8+CjxwYXRoIGQ9Ik0xMzAuMTc4IDE5LjgzNDJWMC4wMDE5NTMxMkgxNDMuNDczVjQuMDM1NUgxMzQuNzg3VjcuNzg5NDRIMTQyLjk5N1YxMS42MzQySDEzNC43ODdWMTUuNzUxN0gxNDMuOTc1VjE5Ljg0MTJMMTMwLjE3OCAxOS44MzQyWiIgZmlsbD0iIzE2MTcyMCIvPgo8cGF0aCBkPSJNMTUwLjI0MSAxOC40OTAxQzE1MC4yNDEgMTguODgwNSAxNTAuMDkxIDE5LjI1NiAxNDkuODIzIDE5LjUzODdDMTQ5LjY4MSAxOS42ODQ3IDE0OS41MTIgMTkuODAwNyAxNDkuMzI1IDE5Ljg3OTlDMTQ5LjEzOCAxOS45NTkxIDE0OC45MzcgMTkuOTk5OSAxNDguNzM0IDE5Ljk5OTlDMTQ4LjUzMSAxOS45OTk5IDE0OC4zMyAxOS45NTkxIDE0OC4xNDMgMTkuODc5OUMxNDcuOTU2IDE5LjgwMDcgMTQ3Ljc4NiAxOS42ODQ3IDE0Ny42NDUgMTkuNTM4N0MxNDcuMzc2IDE5LjI1NiAxNDcuMjI3IDE4Ljg4MDUgMTQ3LjIyNyAxOC40OTAxQzE0Ny4yMjcgMTguMDk5NyAxNDcuMzc2IDE3LjcyNDIgMTQ3LjY0NSAxNy40NDE1QzE0Ny43ODYgMTcuMjk1MSAxNDcuOTU1IDE3LjE3ODcgMTQ4LjE0MiAxNy4wOTkyQzE0OC4zMyAxNy4wMTk3IDE0OC41MzEgMTYuOTc4OCAxNDguNzM0IDE2Ljk3ODhDMTQ4LjkzNyAxNi45Nzg4IDE0OS4xMzggMTcuMDE5NyAxNDkuMzI1IDE3LjA5OTJDMTQ5LjUxMiAxNy4xNzg3IDE0OS42ODIgMTcuMjk1MSAxNDkuODIzIDE3LjQ0MTVDMTUwLjA5MiAxNy43MjQgMTUwLjI0MSAxOC4wOTk2IDE1MC4yNDEgMTguNDkwMVoiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTE2OS4wMTEgMTYuODkyOUgxNjkuMDY3VjAuMDAxOTUzMTJIMTcxLjA3OFYxOS44MzQySDE2OC41NjNMMTU3LjA2MyAyLjc3MzcxSDE1Ny4wMDdWMTkuODM0MkgxNTQuOTk2VjAuMDAxOTUzMTJIMTU3LjUxMUwxNjkuMDExIDE2Ljg5MjlaIiBmaWxsPSIjMTYxNzIwIi8+CjxwYXRoIGQ9Ik0xNzguMzM3IDE4LjA0MTFIMTg4LjkyM1YxOS44MzQySDE3Ni4zMjZWMC4wMDE5NTMxMkgxODguNTg4VjEuNzkzMjhIMTc4LjMzN1Y4LjYwOTA4SDE4Ny45MjFWMTAuNDAwNEgxNzguMzM3VjE4LjA0MTFaIiBmaWxsPSIjMTYxNzIwIi8+CjxwYXRoIGQ9Ik0xOTkuMjAxIDE5LjgzNDJIMTk3LjE5VjEuNzkzMjhIMTkwLjU2OFYwLjAwMTk1MzEySDIwNS44MTlWMS43OTMyOEgxOTkuMTk3TDE5OS4yMDEgMTkuODM0MloiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTg0LjQzMyAxNS42NTg5VjBINzkuNjI4OVYxOS44MzRIODkuODY0NEw5MS42MTA0IDE1LjY1ODlIODQuNDMzWiIgZmlsbD0iIzE2MTcyMCIvPgo8L3N2Zz4K);width:268px;height:44px;background-size:contain}@media (max-width: 576px){.base__icon__svg.icon__home{width:122px;height:22px}}.base__icon__svg.icon__search__white{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTExIDE5QzE1LjQxODMgMTkgMTkgMTUuNDE4MyAxOSAxMUMxOSA2LjU4MTcyIDE1LjQxODMgMyAxMSAzQzYuNTgxNzIgMyAzIDYuNTgxNzIgMyAxMUMzIDE1LjQxODMgNi41ODE3MiAxOSAxMSAxOVoiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CjxwYXRoIGQ9Ik0yMS4wMDA0IDIxTDE2LjY1MDQgMTYuNjUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=)}.base__icon__svg.icon-left{position:absolute;right:16px}.base__icon__svg.icon__back{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTE2LjI1IDEwSDMuNzVNMy43NSAxMEw5LjM3NSAxNS42MjVNMy43NSAxMEw5LjM3NSA0LjM3NSIgc3Ryb2tlPSIjMTYxNzIwIiBzdHJva2Utd2lkdGg9IjEuNSIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=)}.base__icon__svg.icon__close{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIuNjY2MDIgMTMuMzMzMkwxMy4zMzI3IDIuNjY2NU0yLjY2NjAyIDIuNjY2NUwxMy4zMzI3IDEzLjMzMzIiIHN0cm9rZT0iIzlDQTVCMiIgc3Ryb2tlLXdpZHRoPSIxLjUiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8L3N2Zz4K)}.base__icon__svg.icon__filter__mobile{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIiIGhlaWdodD0iMTIiIHZpZXdCb3g9IjAgMCAxMiAxMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTMuMDkwOTEgOS4wNDU0NVY2LjVNMy4wOTA5MSA1LjA0NTQ1VjIuNU02IDkuMDQ1NDVWNS43NzI3M002IDQuMzE4MThWMi41TTguOTA5MDkgOS4wNDU0NVY3LjIyNzI3TTguOTA5MDkgNS43NzI3M1YyLjVNMiA2LjVINC4xODE4Mk00LjkwOTA5IDQuMzE4MThINy4wOTA5MU03LjgxODE4IDcuMjI3MjdIMTAiIHN0cm9rZT0iIzE2MTcyMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=)}.base__icon__svg.icon_non_login_dashboard{width:40px;height:40px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xOS45OTk3IDM2LjY2NzNDMjIuMTkwNiAzNi42NjczIDI0LjMxNjMgMzYuMjUgMjYuMzc2OCAzNS40MTU0QzI4LjQzNzMgMzQuNTgwNyAzMC4yNTAxIDMzLjM4MDkgMzEuODE1IDMxLjgxNkMzMy4zOCAzMC4yNTEgMzQuNTc5OCAyOC40MzgzIDM1LjQxNDQgMjYuMzc3OEMzNi4yNDkgMjQuMzE3MyAzNi42NjYzIDIyLjE5MTYgMzYuNjY2MyAyMC4wMDA3QzM2LjY2NjMgMTcuODA5NyAzNi4yNDkgMTUuNjg0IDM1LjQxNDQgMTMuNjIzNUMzNC41Nzk4IDExLjU2MyAzMy4zOCA5Ljc1MDI2IDMxLjgxNSA4LjE4NTMxQzMwLjI1MDEgNi42MjAzNyAyOC40MzczIDUuNDIwNTggMjYuMzc2OCA0LjU4NTk0QzI0LjMxNjMgMy43NTEzIDIyLjE5MDYgMy4zMzM5OCAxOS45OTk3IDMuMzMzOThDMTcuODA4OCAzLjMzMzk4IDE1LjY4MyAzLjc1MTMgMTMuNjIyNSA0LjU4NTk0QzExLjU2MiA1LjQyMDU4IDkuNzQ5MjggNi42MjAzNyA4LjE4NDM0IDguMTg1MzFDNi42MTkzOSA5Ljc1MDI2IDUuNDE5NiAxMS41NjMgNC41ODQ5NiAxMy42MjM1QzMuNzUwMzMgMTUuNjg0IDMuMzMzMDEgMTcuODA5NyAzLjMzMzAxIDIwLjAwMDdDMy4zMzMwMSAyMi4xOTE2IDMuNzUwMzMgMjQuMzE3MyA0LjU4NDk2IDI2LjM3NzhDNS40MTk2IDI4LjQzODMgNi42MTkzOSAzMC4yNTEgOC4xODQzNCAzMS44MTZDOS43NDkyOCAzMy4zODA5IDExLjU2MiAzNC41ODA3IDEzLjYyMjUgMzUuNDE1NEMxNS42ODMgMzYuMjUgMTcuODA4OCAzNi42NjczIDE5Ljk5OTcgMzYuNjY3M1pNMzAuNjQxNSAyOC4wNjAxQzI5LjU0NiAyNi43NTYgMjcuNzcyNCAyNS43Mzg3IDI1LjMyMDYgMjUuMDA4NEMyMy4zOTA1IDI0LjQzNDYgMjEuNjE2OSAyNC4xNDc3IDE5Ljk5OTggMjQuMTQ3N0MxOC4zODI3IDI0LjE0NzcgMTYuNjA5MSAyNC40MzQ2IDE0LjY3OSAyNS4wMDg0QzEyLjIyNzMgMjUuNzM4NyAxMC40NTM3IDI2Ljc1NiA5LjM1ODIgMjguMDYwMUM3LjUzMjQzIDI1LjY2MDUgNi42MTk1NSAyMi45NzQgNi42MTk1NSAyMC4wMDA2QzYuNjE5NTUgMTcuNjAxIDcuMjE5NDQgMTUuMzcxIDguNDE5MjMgMTMuMzEwNUM5LjYxOTAzIDExLjI1IDExLjI0OTIgOS42MTk4IDEzLjMwOTcgOC40MjAwMUMxNS4zNzAyIDcuMjIwMjIgMTcuNjAwMiA2LjYyMDMyIDE5Ljk5OTggNi42MjAzMkMyMi4zOTk0IDYuNjIwMzIgMjQuNjI5NSA3LjIyMDIyIDI2LjY5IDguNDIwMDFDMjguNzUwNSA5LjYxOTggMzAuMzgwNiAxMS4yNSAzMS41ODA0IDEzLjMxMDVDMzIuNzgwMiAxNS4zNzEgMzMuMzgwMSAxNy42MDEgMzMuMzgwMSAyMC4wMDA2QzMzLjM4MDEgMjIuOTc0IDMyLjQ2NzIgMjUuNjYwNSAzMC42NDE1IDI4LjA2MDFaTTE5Ljk5OTcgMjEuNjU5NUMyMS42MDcxIDIxLjY1OTUgMjIuOTgxMiAyMS4wOTg3IDI0LjEyMTkgMTkuOTc3MkMyNS4yNjI2IDE4Ljg1NTYgMjUuODMzIDE3LjQ4NjMgMjUuODMzIDE1Ljg2OTJDMjUuODMzIDE0LjI1MjEgMjUuMjYyNiAxMi44Njk3IDI0LjEyMTkgMTEuNzIyMUMyMi45ODEyIDEwLjU3NDUgMjEuNjA3MSAxMC4wMDA3IDE5Ljk5OTcgMTAuMDAwN0MxOC4zOTIzIDEwLjAwMDcgMTcuMDE4MiAxMC41NzQ1IDE1Ljg3NzUgMTEuNzIyMUMxNC43MzY3IDEyLjg2OTcgMTQuMTY2MyAxNC4yNTIxIDE0LjE2NjMgMTUuODY5MkMxNC4xNjYzIDE3LjQ4NjMgMTQuNzM2NyAxOC44NTU2IDE1Ljg3NzUgMTkuOTc3MkMxNy4wMTgyIDIxLjA5ODcgMTguMzkyMyAyMS42NTk1IDE5Ljk5OTcgMjEuNjU5NVpNMjAuMDAwMyAxOC4zNTc1QzE5LjMyMjIgMTguMzU3NSAxOC43MzUzIDE4LjEwOTcgMTguMjM5OCAxNy42MTQxQzE3Ljc0NDIgMTcuMTE4NiAxNy40OTY0IDE2LjUxODcgMTcuNDk2NCAxNS44MTQ0QzE3LjQ5NjQgMTUuMTEwMiAxNy43NDQyIDE0LjUyMzQgMTguMjM5OCAxNC4wNTM5QzE4LjczNTMgMTMuNTg0NCAxOS4zMjIyIDEzLjM0OTcgMjAuMDAwMyAxMy4zNDk3QzIwLjY3ODUgMTMuMzQ5NyAyMS4yNjUzIDEzLjU4NDQgMjEuNzYwOSAxNC4wNTM5QzIyLjI1NjUgMTQuNTIzNCAyMi41MDQyIDE1LjExMDIgMjIuNTA0MiAxNS44MTQ0QzIyLjUwNDIgMTYuNTE4NyAyMi4yNTY1IDE3LjExODYgMjEuNzYwOSAxNy42MTQxQzIxLjI2NTMgMTguMTA5NyAyMC42Nzg1IDE4LjM1NzUgMjAuMDAwMyAxOC4zNTc1Wk0xOS45OTk1IDMzLjM4MDlDMTYuOTIxOCAzMy4zODA5IDE0LjE4MzEgMzIuNDE1OCAxMS43ODM1IDMwLjQ4NTdDMTIuMTQ4NyAyOS43NTU0IDEzLjIwNSAyOS4wNzczIDE0Ljk1MjUgMjguNDUxM0MxNi43MDAxIDI3LjgyNTMgMTguMzgyNCAyNy41MTI0IDE5Ljk5OTUgMjcuNTEyNEMyMS42MTY2IDI3LjUxMjQgMjMuMjk4OSAyNy44MjUzIDI1LjA0NjQgMjguNDUxM0MyNi43OTQgMjkuMDc3MyAyNy44NTAzIDI5Ljc1NTQgMjguMjE1NSAzMC40ODU3QzI1LjgxNTkgMzIuNDE1OCAyMy4wNzcyIDMzLjM4MDkgMTkuOTk5NSAzMy4zODA5WiIgZmlsbD0iIzFGMjEyNCIvPgo8L3N2Zz4K)}.base__icon__svg.icon_create_template_dashboard{width:40px;height:40px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiByeD0iOCIgZmlsbD0iIzFGMjEyNCIvPgo8cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGNsaXAtcnVsZT0iZXZlbm9kZCIgZD0iTTIwLjQ5OSAyOEMyMC43NzU2IDI4IDIwLjk5OTYgMjcuNzc1NiAyMC45OTkgMjcuNDk5TDIwLjk4NjYgMjAuOTg2NkwyNy41MDEgMjAuOTc0MUMyNy43NzY3IDIwLjk3MzYgMjggMjAuNzQ5OSAyOCAyMC40NzQxVjE5LjUwMUMyOCAxOS4yMjQ0IDI3Ljc3NTYgMTkuMDAwNCAyNy40OTkgMTkuMDAxTDIwLjk4NjYgMTkuMDEzNEwyMC45OTkgMTIuNTAxQzIwLjk5OTYgMTIuMjI0NCAyMC43NzU2IDEyIDIwLjQ5OSAxMkgxOS41MjU5QzE5LjI1MDEgMTIgMTkuMDI2NCAxMi4yMjMzIDE5LjAyNTkgMTIuNDk5TDE5LjAxMzQgMTkuMDEzNEwxMi41MDEgMTkuMDAxQzEyLjIyNDQgMTkuMDAwNCAxMiAxOS4yMjQ0IDEyIDE5LjUwMVYyMC40NzQxQzEyIDIwLjc0OTkgMTIuMjIzMyAyMC45NzM2IDEyLjQ5OSAyMC45NzQxTDE5LjAxMzQgMjAuOTg2NkwxOS4wMjU5IDI3LjUwMUMxOS4wMjY0IDI3Ljc3NjcgMTkuMjUwMSAyOCAxOS41MjU5IDI4SDIwLjQ5OVoiIGZpbGw9IndoaXRlIi8+Cjwvc3ZnPgo=)}.base__icon__svg.icon_home_dashboard{width:24px;height:24px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xMiAyQzEyLjMyNDggMiAxMi42NDExIDIuMTAzOTQgMTIuOTAyNSAyLjI5NjZMMjEuMTg2NCA4LjQwMDVDMjEuNjk4IDguNzc3NDcgMjIgOS4zNzUxMyAyMiAxMC4wMTA2VjIxQzIyIDIxLjU1MjMgMjEuNTUyMyAyMiAyMSAyMkgxNUMxNC40NDc3IDIyIDE0IDIxLjU1MjMgMTQgMjFWMTZDMTQgMTQuODk1NCAxMy4xMDQ2IDE0IDEyIDE0QzEwLjg5NTQgMTQgMTAgMTQuODk1NCAxMCAxNlYyMUMxMCAyMS41NTIzIDkuNTUyMjggMjIgOSAyMkgzQzIuNDQ3NzIgMjIgMiAyMS41NTIzIDIgMjFWMTAuMDEwNkMyIDkuMzc1MTMgMi4zMDIgOC43Nzc0NyAyLjgxMzYgOC40MDA1TDExLjA5NzUgMi4yOTY2QzExLjM1ODkgMi4xMDM5NCAxMS42NzUyIDIgMTIgMlpNMjAgMTAuMDEwNkwxMiA0LjExNDk5TDQgMTAuMDEwNlYyMEg4VjE2QzggMTMuODU3OCA5LjY4Mzk3IDEyLjEwODkgMTEuODAwNCAxMi4wMDQ5TDEyIDEyQzE0LjE0MjIgMTIgMTUuODkxMSAxMy42ODQgMTUuOTk1MSAxNS44MDA0TDE2IDE2VjIwSDIwVjEwLjAxMDZaIiBmaWxsPSIjMUYyMTI0Ii8+Cjwvc3ZnPgo=)}.base__icon__svg.icon_recent_dashboard{width:24px;height:24px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xMyAyMUMxNC42MjUgMjEgMTYuMTMyOCAyMC41OTM4IDE3LjUyMzQgMTkuNzgxMkMxOC45MTQxIDE4Ljk2ODggMjAuMDA3OCAxNy44NzUgMjAuODA0NyAxNi41QzIxLjYwMTYgMTUuMTI1IDIyIDEzLjYyNSAyMiAxMkMyMiAxMC4zNzUgMjEuNjAxNiA4Ljg3NSAyMC44MDQ3IDcuNUMyMC4wMDc4IDYuMTI1IDE4LjkxNDEgNS4wMzEyNSAxNy41MjM0IDQuMjE4NzVDMTYuMTMyOCAzLjQwNjI1IDE0LjYyNSAzIDEzIDNDMTEuMzc1IDMgOS44NzUgMy40MDYyNSA4LjUgNC4yMTg3NUM3LjEyNSA1LjAzMTI1IDYuMDMxMjUgNi4xMjUgNS4yMTg3NSA3LjVDNC40MDYyNSA4Ljg3NSA0IDEwLjM3NSA0IDEySDFMNC45ODQzOCAxNi4wMzEyTDkuMDE1NjIgMTJINi4wMTU2MkM2LjAxNTYyIDEwLjcxODggNi4zMjgxMiA5LjU0Njg4IDYuOTUzMTIgOC40ODQzOEM3LjU3ODEyIDcuNDIxODggOC40Mjk2OSA2LjU3ODEyIDkuNTA3ODEgNS45NTMxMkMxMC41ODU5IDUuMzI4MTIgMTEuNzUgNS4wMTU2MiAxMyA1LjAxNTYyQzEzLjkzNzUgNS4wMTU2MiAxNC44MzU5IDUuMTg3NSAxNS42OTUzIDUuNTMxMjVDMTYuNTU0NyA1Ljg3NSAxNy4zMTI1IDYuMzc1IDE3Ljk2ODggNy4wMzEyNUMxOC42MjUgNy42ODc1IDE5LjEzMjggOC40NDUzMSAxOS40OTIyIDkuMzA0NjlDMTkuODUxNiAxMC4xNjQxIDIwLjAzMTIgMTEuMDYyNSAyMC4wMzEyIDEyQzIwLjAzMTIgMTMuMjgxMiAxOS43MTA5IDE0LjQ1MzEgMTkuMDcwMyAxNS41MTU2QzE4LjQyOTcgMTYuNTc4MSAxNy41NzgxIDE3LjQyMTkgMTYuNTE1NiAxOC4wNDY5QzE1LjQ1MzEgMTguNjcxOSAxNC4yODEyIDE4Ljk4NDQgMTMgMTguOTg0NEMxMi4wNjI1IDE4Ljk4NDQgMTEuMTcxOSAxOC44MDQ3IDEwLjMyODEgMTguNDQ1M0M5LjQ4NDM4IDE4LjA4NTkgOC43MzQzOCAxNy41NzgxIDguMDc4MTIgMTYuOTIxOUw2LjY3MTg4IDE4LjM3NUM3LjQ4NDM4IDE5LjE4NzUgOC40Mzc1IDE5LjgyODEgOS41MzEyNSAyMC4yOTY5QzEwLjYyNSAyMC43NjU2IDExLjc4MTIgMjEgMTMgMjFaTTE2LjI1MjMgMTUuNTVMMTcgMTQuMzMwN0wxMy40OTUzIDEyLjIyMDVWOEgxMlYxMi45NzA4TDE2LjI1MjMgMTUuNTVaIiBmaWxsPSIjMUYyMTI0Ii8+Cjwvc3ZnPgo=)}.base__icon__svg.icon_brand_profile_dashboard{width:24px;height:24px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0yMCA0QzIxLjEwNDYgNCAyMiA0Ljg5NTQzIDIyIDZWMThDMjIgMTkuMTA0NiAyMS4xMDQ2IDIwIDIwIDIwSDRDMi44OTU0MyAyMCAyIDE5LjEwNDYgMiAxOFY2QzIgNC44OTU0MyAyLjg5NTQzIDQgNCA0SDIwWk0xMCA2SDRWMThIMTBWNlpNMTIgNlYxM0gyMFY2SDEyWk0xMiAxOFYxNUgxNVYxOEgxMlpNMTcgMThIMjBWMTVIMTdWMThaIiBmaWxsPSIjMUYyMTI0Ii8+Cjwvc3ZnPgo=)}.base__icon__svg.icon_brand_template_dashboard{width:24px;height:24px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xMSAyQzEyLjEwNDYgMiAxMyAyLjg5NTQzIDEzIDRWMTBDMTMgMTEuMTA0NiAxMi4xMDQ2IDEyIDExIDEySDRDMi44OTU0MyAxMiAyIDExLjEwNDYgMiAxMFY0QzIgMi44OTU0MyAyLjg5NTQzIDIgNCAySDExWk0xMSA0SDRWMTBIMTFWNFoiIGZpbGw9IiMxRjIxMjQiLz4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0yMiA0QzIyIDIuODk1NDMgMjEuMTA0NiAyIDIwIDJIMTdDMTUuODk1NCAyIDE1IDIuODk1NDMgMTUgNFYxMEMxNSAxMS4xMDQ2IDE1Ljg5NTQgMTIgMTcgMTJIMjBDMjEuMTA0NiAxMiAyMiAxMS4xMDQ2IDIyIDEwVjRaTTE3IDRIMjBWMTBIMTdWNFoiIGZpbGw9IiMxRjIxMjQiLz4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0yMCAxNkMyMCAxNC44OTU0IDE5LjEwNDYgMTQgMTggMTRINkM0Ljg5NTQzIDE0IDQgMTQuODk1NCA0IDE2VjIwQzQgMjEuMTA0NiA0Ljg5NTQzIDIyIDYgMjJIMThDMTkuMTA0NiAyMiAyMCAyMS4xMDQ2IDIwIDIwVjE2Wk02IDE2SDE4VjIwSDZWMTZaIiBmaWxsPSIjMUYyMTI0Ii8+Cjwvc3ZnPgo=)}.base__icon__svg.icon_folder_dashboard{width:24px;height:24px;background-image:url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgZmlsbD0ibm9uZSI+PHBhdGggZmlsbD0iIzFGMjEyNCIgZmlsbC1ydWxlPSJldmVub2RkIiBkPSJtMTAgNCAyIDJoOGEyIDIgMCAwIDEgMiAydjEwYTIgMiAwIDAgMS0yIDJINGEyIDIgMCAwIDEtMi0yVjZhMiAyIDAgMCAxIDItMmg2Wk00IDh2MTBoMTZWOEg0WiIgY2xpcC1ydWxlPSJldmVub2RkIi8+PC9zdmc+)}.base__icon__svg.icon_company_dashboard{width:24px;height:24px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTExIDExSDlWMTNIMTFWMTFaIiBmaWxsPSIjMUYyMTI0Ii8+CjxwYXRoIGQ9Ik05IDdIMTFWOUg5VjdaIiBmaWxsPSIjMUYyMTI0Ii8+CjxwYXRoIGQ9Ik0xNSAxMUgxM1YxM0gxNVYxMVoiIGZpbGw9IiMxRjIxMjQiLz4KPHBhdGggZD0iTTEzIDdIMTVWOUgxM1Y3WiIgZmlsbD0iIzFGMjEyNCIvPgo8cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGNsaXAtcnVsZT0iZXZlbm9kZCIgZD0iTTMgMjFWMTlINVYzSDE5VjE5SDIxVjIxSDNaTTE3IDE5SDE0VjE1SDEwVjE5SDdWNUgxN1YxOVoiIGZpbGw9IiMxRjIxMjQiLz4KPC9zdmc+Cg==)}.base__icon__svg.icon_left_arrow{background-image:url(data:image/svg+xml;base64,IDxzdmcgd2lkdGg9IjIwIiBoZWlnaHQ9IjIwIiB2aWV3Qm94PSIwIDAgMjAgMjAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CiAgICAgICAgICAgICAgPHBhdGgKICAgICAgICAgICAgICAgIGQ9Ik0xNi4yNSAxMEgzLjc1TTMuNzUgMTBMOS4zNzUgMTUuNjI1TTMuNzUgMTBMOS4zNzUgNC4zNzUiCiAgICAgICAgICAgICAgICBzdHJva2U9IiMxNjE3MjAiCiAgICAgICAgICAgICAgICBzdHJva2Utd2lkdGg9IjEuNSIKICAgICAgICAgICAgICAgIHN0cm9rZS1saW5lY2FwID0icm91bmQiCiAgICAgICAgICAgICAgICBzdHJva2UtbGluZWpvaW49InJvdW5kIgogICAgICAgICAgICAgIC8+CiAgICAgICAgICAgIDwvc3ZnPg==)}.base__icon__svg.icon_share_pirates{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICAgICAgICAgIDxwYXRoICBmaWxsPSIjMTYxNzIwIiBkPSJNMjIgMTJDMjIgMTcuNTI0MiAxNy41MjQyIDIyIDEyIDIyQzEwLjk2NzcgMjIgOS45NzU4MSAyMS44NDI3IDkuMDQwMzIgMjEuNTUyNEM5LjQ0NzU4IDIwLjg4NzEgMTAuMDU2NSAxOS43OTg0IDEwLjI4MjMgMTguOTMxNUMxMC40MDMyIDE4LjQ2MzcgMTAuOTAzMiAxNi41NTI0IDEwLjkwMzIgMTYuNTUyNEMxMS4yMjk4IDE3LjE3MzQgMTIuMTgxNSAxNy43MDE2IDEzLjE5MzUgMTcuNzAxNkMxNi4yMDk3IDE3LjcwMTYgMTguMzgzMSAxNC45Mjc0IDE4LjM4MzEgMTEuNDc5OEMxOC4zODMxIDguMTc3NDIgMTUuNjg1NSA1LjcwNTY1IDEyLjIxNzcgNS43MDU2NUM3LjkwMzIzIDUuNzA1NjUgNS42MDg4NyA4LjYwMDgxIDUuNjA4ODcgMTEuNzU4MUM1LjYwODg3IDEzLjIyNTggNi4zOTExMyAxNS4wNTI0IDcuNjM3MSAxNS42MzMxQzcuODI2NjEgMTUuNzIxOCA3LjkyNzQyIDE1LjY4MTUgNy45NzE3NyAxNS41QzguMDA0MDMgMTUuMzYyOSA4LjE3MzM5IDE0LjY4MTUgOC4yNSAxNC4zNjY5QzguMjc0MTkgMTQuMjY2MSA4LjI2MjEgMTQuMTc3NCA4LjE4MTQ1IDE0LjA4MDZDNy43NzQxOSAxMy41NzY2IDcuNDQzNTUgMTIuNjU3MyA3LjQ0MzU1IDExLjc5ODRDNy40NDM1NSA5LjU5Mjc0IDkuMTEyOSA3LjQ1OTY4IDExLjk1OTcgNy40NTk2OEMxNC40MTUzIDcuNDU5NjggMTYuMTM3MSA5LjEzMzA2IDE2LjEzNzEgMTEuNTI4MkMxNi4xMzcxIDE0LjIzMzkgMTQuNzcwMiAxNi4xMDg5IDEyLjk5MTkgMTYuMTA4OUMxMi4wMTIxIDE2LjEwODkgMTEuMjc0MiAxNS4yOTg0IDExLjUxMjEgMTQuMzAyNEMxMS43OTQ0IDEzLjExMjkgMTIuMzM4NyAxMS44MzA2IDEyLjMzODcgMTAuOTcxOEMxMi4zMzg3IDEwLjIwNTYgMTEuOTI3NCA5LjU2NDUyIDExLjA3MjYgOS41NjQ1MkMxMC4wNjg1IDkuNTY0NTIgOS4yNjIxIDEwLjYwMDggOS4yNjIxIDExLjk5MTlDOS4yNjIxIDEyLjg3OSA5LjU2MDQ4IDEzLjQ3NTggOS41NjA0OCAxMy40NzU4QzkuNTYwNDggMTMuNDc1OCA4LjU3MjU4IDE3LjY2MTMgOC4zOTExMyAxOC40NDM1QzguMTg5NTIgMTkuMzA2NCA4LjI3MDE2IDIwLjUyNDIgOC4zNTQ4NCAyMS4zMTQ1QzQuNjM3MSAxOS44NTg5IDIgMTYuMjM3OSAyIDEyQzIgNi40NzU4MSA2LjQ3NTgxIDIgMTIgMkMxNy41MjQyIDIgMjIgNi40NzU4MSAyMiAxMloiIC8+CiAgICAgICAgPC9zdmc+)}.base__icon__svg.icon_heart{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjgiIGhlaWdodD0iMjgiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICAgICAgICAgIDxwYXRoCiAgICAgICAgICAgIGQ9Ik0xMy44OTQxIDMuMDczMzNDMTMuNTUzNiAyLjczMjY3IDEzLjE0OTMgMi40NjI0MyAxMi43MDQzIDIuMjc4MDVDMTIuMjU5MyAyLjA5MzY4IDExLjc4MjQgMS45OTg3OCAxMS4zMDA3IDEuOTk4NzhDMTAuODE5MSAxLjk5ODc4IDEwLjM0MjEgMi4wOTM2OCA5Ljg5NzE2IDIuMjc4MDVDOS40NTIxOSAyLjQ2MjQzIDkuMDQ3OSAyLjczMjY3IDguNzA3NCAzLjA3MzMzTDguMDAwNzMgMy43OEw3LjI5NDA2IDMuMDczMzNDNi42MDYyNyAyLjM4NTUzIDUuNjczNDIgMS45OTkxNCA0LjcwMDczIDEuOTk5MTRDMy43MjgwNCAxLjk5OTE0IDIuNzk1MTkgMi4zODU1MyAyLjEwNzQgMy4wNzMzM0MxLjQxOTYgMy43NjExMiAxLjAzMzIgNC42OTM5NyAxLjAzMzIgNS42NjY2NkMxLjAzMzIgNi42MzkzNSAxLjQxOTYgNy41NzIyIDIuMTA3NCA4LjI2TDIuODE0MDYgOC45NjY2Nkw4LjAwMDczIDE0LjE1MzNMMTMuMTg3NCA4Ljk2NjY2TDEzLjg5NDEgOC4yNkMxNC4yMzQ3IDcuOTE5NDkgMTQuNTA1IDcuNTE1MjEgMTQuNjg5MyA3LjA3MDIzQzE0Ljg3MzcgNi42MjUyNiAxNC45Njg2IDYuMTQ4MzIgMTQuOTY4NiA1LjY2NjY2QzE0Ljk2ODYgNS4xODUgMTQuODczNyA0LjcwODA3IDE0LjY4OTMgNC4yNjMwOUMxNC41MDUgMy44MTgxMiAxNC4yMzQ3IDMuNDEzODMgMTMuODk0MSAzLjA3MzMzWiIKICAgICAgICAgICAgc3Ryb2tlPSIjMTYxNzIwIgogICAgICAgICAgICBzdHJva2Utd2lkdGg9IjEuMzMzMzMiCiAgICAgICAgICAgIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIKICAgICAgICAgICAgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIKICAgICAgICAgIC8+CiAgICAgICAgPC9zdmc+)}.base__icon__svg.icon_share{background-image:url(data:image/svg+xml;base64,CgogPHN2ZyB3aWR0aD0iMjgiIHN0cm9rZT0iIzE2MTcyMCIgaGVpZ2h0PSIyOCIgdmlld0JveD0iMCAwIDI4IDI4IiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgogICAgICAgICAgPHBhdGgKICAgICAgICAgICAgZD0iTTIxIDkuMzMzMzdDMjIuOTMzIDkuMzMzMzcgMjQuNSA3Ljc2NjM3IDI0LjUgNS44MzMzN0MyNC41IDMuOTAwMzggMjIuOTMzIDIuMzMzMzcgMjEgMi4zMzMzN0MxOS4wNjcgMi4zMzMzNyAxNy41IDMuOTAwMzggMTcuNSA1LjgzMzM3QzE3LjUgNy43NjYzNyAxOS4wNjcgOS4zMzMzNyAyMSA5LjMzMzM3WiIKICAgICAgICAgICAgc3Ryb2tlLXdpZHRoPSIyLjUiCiAgICAgICAgICAgIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIKICAgICAgICAgICAgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIKICAgICAgICAgIC8+CiAgICAgICAgICA8cGF0aAogICAgICAgICAgICBkPSJNNyAxNy41QzguOTMzIDE3LjUgMTAuNSAxNS45MzMgMTAuNSAxNEMxMC41IDEyLjA2NyA4LjkzMyAxMC41IDcgMTAuNUM1LjA2NyAxMC41IDMuNSAxMi4wNjcgMy41IDE0QzMuNSAxNS45MzMgNS4wNjcgMTcuNSA3IDE3LjVaIgogICAgICAgICAgICBzdHJva2Utd2lkdGg9IjIuNSIKICAgICAgICAgICAgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIgogICAgICAgICAgICBzdHJva2UtbGluZWpvaW49InJvdW5kIgogICAgICAgICAgLz4KICAgICAgICAgIDxwYXRoCiAgICAgICAgICAgIGQ9Ik0yMSAyNS42NjY2QzIyLjkzMyAyNS42NjY2IDI0LjUgMjQuMDk5NiAyNC41IDIyLjE2NjZDMjQuNSAyMC4yMzM2IDIyLjkzMyAxOC42NjY2IDIxIDE4LjY2NjZDMTkuMDY3IDE4LjY2NjYgMTcuNSAyMC4yMzM2IDE3LjUgMjIuMTY2NkMxNy41IDI0LjA5OTYgMTkuMDY3IDI1LjY2NjYgMjEgMjUuNjY2NloiCiAgICAgICAgICAgIHN0cm9rZS13aWR0aD0iMi41IgogICAgICAgICAgICBzdHJva2UtbGluZWNhcD0icm91bmQiCiAgICAgICAgICAgIHN0cm9rZS1saW5lam9pbj0icm91bmQiCiAgICAgICAgICAvPgogICAgICAgICAgPHBhdGggZD0iTTEwLjAyMzQgMTUuNzYxN0wxNy45OTE4IDIwLjQwNTEiIHN0cm9rZS13aWR0aD0iMi41IiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiIC8+CiAgICAgICAgICA8cGF0aCBkPSJNMTcuOTgwMSA3LjU5NDk3TDEwLjAyMzQgMTIuMjM4MyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIgLz4KPC9zdmc+Cg==)}.base__icon__svg.icon__download__white{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTciIGhlaWdodD0iMTciIHZpZXdCb3g9IjAgMCAxNyAxNyIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzU0MjZfNDAzNzkpIj4KPHBhdGggZD0iTTEuNSAxNi4wOTUySDE1LjVWMTQuMDk1MkgxLjVWMTYuMDk1MlpNMTUuNSA1LjA5NTIxSDExLjVWLTAuOTA0Nzg1SDUuNVY1LjA5NTIxSDEuNUw4LjUgMTIuMDk1MkwxNS41IDUuMDk1MjFaIiBmaWxsPSJ3aGl0ZSIvPgo8L2c+CjxkZWZzPgo8Y2xpcFBhdGggaWQ9ImNsaXAwXzU0MjZfNDAzNzkiPgo8cmVjdCB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIGZpbGw9IndoaXRlIiB0cmFuc2Zvcm09InRyYW5zbGF0ZSgtMy41IC0zLjkwNDc5KSIvPgo8L2NsaXBQYXRoPgo8L2RlZnM+Cjwvc3ZnPgo=)}.base__icon__svg.icon__download__1{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTQiIGhlaWdodD0iMTQiIHZpZXdCb3g9IjAgMCAxNCAxNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjAwMDY1IDkuOTE2NjdMOS4zMzM5OCA3LjU2NzczSDcuNTc3MTJWMS43NUg2LjQyNDE4VjcuNTY3NzNINC42NjczMkw3LjAwMDY1IDkuOTE2NjdaTTExLjY2NzMgMTIuMjVWMTEuMDgzM0gyLjMzMzk4VjEyLjI1SDExLjY2NzNaIiBmaWxsPSIjMUYyMTI0Ii8+Cjwvc3ZnPgo=)}.base__icon__svg.icon__edit__1{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjEiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMSAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEzLjk4NjMgMi4yNzc1OUwxMi40MDkyIDMuODU0NzFMMTYuNjQ1MyA4LjA5MDc2TDE4LjIyMjQgNi41MTM2NEMxOS4wMzcgNS42OTkwMiAxOS4wMzcgNC4zNzkzMyAxOC4yMjI0IDMuNTY0N0wxNi45Mzg1IDIuMjc3NTlDMTYuMTIzOSAxLjQ2Mjk3IDE0LjgwNDIgMS40NjI5NyAxMy45ODk2IDIuMjc3NTlIMTMuOTg2M1pNMTEuNjcyOCA0LjU5MTEzTDQuMDc3MjIgMTIuMTlDMy43MzgzNCAxMi41Mjg4IDMuNDkwNjkgMTIuOTQ5MiAzLjM1Mzg0IDEzLjQwODZMMi4yMDAzMyAxNy4zMjg2QzIuMTE4ODcgMTcuNjA1NiAyLjE5MzgxIDE3LjkwMjEgMi4zOTU4NCAxOC4xMDQxQzIuNTk3ODYgMTguMzA2MiAyLjg5NDM5IDE4LjM4MTEgMy4xNjgxIDE4LjMwMjlMNy4wODgwOCAxNy4xNDk0QzcuNTQ3NTIgMTcuMDEyNSA3Ljk2Nzg3IDE2Ljc2NDkgOC4zMDY3NSAxNi40MjZMMTUuOTA4OCA4LjgyNzE4TDExLjY3MjggNC41OTExM1oiIGZpbGw9IndoaXRlIi8+Cjwvc3ZnPgo=)}.base__icon__svg.triangle{width:15px;height:15px;margin-right:8px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTUiIHZpZXdCb3g9IjAgMCAxNiAxNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0zLjgwODgxIDIuODIzNDNMMTEuODU3NCAzLjE3OTM2TDcuNTI0ODYgOS45NzE2OEwzLjgwODgxIDIuODIzNDNaTTAuMzYxOTA4IDEuNTkwMTNDMC4wMjgyMjM1IDAuOTQ4MjUgMC41MTQ1MjYgMC4xODU4NDkgMS4yMzcyNSAwLjIxNzgxTDE0LjY0ODkgMC44MTA5MDVDMTUuMzcxNyAwLjg0Mjg2NSAxNS43ODg4IDEuNjQ1MjIgMTUuMzk5NyAyLjI1NTE0TDguMTgwMjQgMTMuNTczNEM3Ljc5MTIgMTQuMTgzNCA2Ljg4Nzc5IDE0LjE0MzQgNi41NTQxMSAxMy41MDE1TDAuMzYxOTA4IDEuNTkwMTNaIiBmaWxsPSIjRkY1MDM4Ii8+Cjwvc3ZnPgo=)}.base__icon__svg.triangle1{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMTgiIHZpZXdCb3g9IjAgMCAyMCAxOCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xNS4xMDA5IDQuMjg1OUw5LjExNzM4IDEyLjgxOTJMNC41Nzg0OCAzLjQ2NzQxTDE1LjEwMDkgNC4yODU5Wk0xOC44NjQ0IDEuMzY3ODZDMTkuODA5MyAxLjQ0MTM2IDIwLjMxODcgMi40OTEwNCAxOS43ODE0IDMuMjU3MjlMOS44MTA4NCAxNy40NzY2QzkuMjczNTQgMTguMjQyOCA4LjA5MjQ2IDE4LjE1MSA3LjY4NDg4IDE3LjMxMTJMMC4xMjE1NDQgMS43MjgwNEMtMC4yODYwMyAwLjg4ODI5NiAwLjM4NTU4NiAtMC4wNjk1MTUyIDEuMzMwNDYgMC4wMDM5ODI1NEwxOC44NjQ0IDEuMzY3ODZaIiBmaWxsPSIjRkY1MDM4Ii8+Cjwvc3ZnPgo=)}.base__icon__svg.gages{width:30px;height:30px;margin-right:12px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjYiIGhlaWdodD0iMjYiIHZpZXdCb3g9IjAgMCAyNiAyNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTI0LjgzMzYgMTkuNzI3OUMyNS4zNjQ3IDIwLjI1MTIgMjUuMzc0NyAyMS4xMTEyIDI0LjgwNTkgMjEuNTkzMUMyMy42NTA4IDIyLjU3MTYgMjIuMzUyMyAyMy4zNzE0IDIwLjk1MzMgMjMuOTYzMUMxOS4xMzkxIDI0LjczMDUgMTcuMTkxNSAyNS4xMzMgMTUuMjIxNyAyNS4xNDc3QzEzLjI1MiAyNS4xNjI0IDExLjI5ODYgMjQuNzg5IDkuNDczMTQgMjQuMDQ4N0M3LjY0NzY5IDIzLjMwODUgNS45ODU5MSAyMi4yMTYgNC41ODI2OCAyMC44MzM1QzMuMTc5NDUgMTkuNDUxMSAyLjA2MjI2IDE3LjgwNTggMS4yOTQ4OSAxNS45OTE2QzAuNTI3NTIyIDE0LjE3NzMgMC4xMjUwMDEgMTIuMjI5OCAwLjExMDMxMyAxMC4yNkMwLjA5NTYyNDYgOC4yOTAyIDAuNDY5MDU2IDYuMzM2ODIgMS4yMDkyOSA0LjUxMTM3QzEuNzgwMDkgMy4xMDM3MyAyLjU2MDM5IDEuNzkzNDEgMy41MjE1NyAwLjYyMzkxNUMzLjk5NDk3IDAuMDQ3OTEgNC44NTUwNiAwLjA0NTA5NzEgNS4zODYxOSAwLjU2ODM1OUM1LjkxNzMxIDEuMDkxNjIgNS45MTY5NyAxLjk0MjI3IDUuNDU1MDQgMi41Mjc1MUM0LjczNjUxIDMuNDM3ODUgNC4xNDg5MSA0LjQ0NzA2IDMuNzExNCA1LjUyNTk5QzMuMTA0NDEgNy4wMjI4NiAyLjc5ODE5IDguNjI0NjMgMi44MTAyNCAxMC4yMzk4QzIuODIyMjggMTEuODU1MSAzLjE1MjM1IDEzLjQ1MjEgMy43ODE1OSAxNC45Mzk3QzQuNDEwODQgMTYuNDI3NCA1LjMyNjkzIDE3Ljc3NjUgNi40Nzc1OCAxOC45MTAyQzcuNjI4MjIgMjAuMDQzOCA4Ljk5MDg4IDIwLjkzOTYgMTAuNDg3OCAyMS41NDY2QzExLjk4NDYgMjIuMTUzNiAxMy41ODY0IDIyLjQ1OTggMTUuMjAxNiAyMi40NDc4QzE2LjgxNjggMjIuNDM1NyAxOC40MTM5IDIyLjEwNTcgMTkuOTAxNSAyMS40NzY0QzIwLjk3MzggMjEuMDIyOSAyMS45NzQxIDIwLjQyMDMgMjIuODczNiAxOS42ODgzQzIzLjQ1MTkgMTkuMjE3NyAyNC4zMDI1IDE5LjIwNDYgMjQuODMzNiAxOS43Mjc5WiIgZmlsbD0iI0ZGNTAzOCIvPgo8L3N2Zz4K)}.base__icon__svg.gages1{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjMiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyMyAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTAuODEwNzUzIDE4LjM4NzFDMC4yNDY1MiAxOS4wMzE0IDAuMzA2NzMzIDIwLjA0NjIgMS4wNjgyMiAyMC41NzE0QzIuMTgxNzYgMjEuMzM5MyAzLjQwODY3IDIxLjk0MTcgNC43MDgwNCAyMi4zNTYyQzYuMzkzMDggMjIuODkzOSA4LjE2Njk2IDIzLjEwNTEgOS45Mjg0MSAyMi45Nzc4QzExLjY4OTkgMjIuODUwNiAxMy40MDQ0IDIyLjM4NzQgMTQuOTc0MSAyMS42MTQ2QzE2LjU0MzcgMjAuODQxOSAxNy45Mzc5IDE5Ljc3NDcgMTkuMDc2OCAxOC40NzQxQzIwLjIxNTggMTcuMTczNSAyMS4wNzczIDE1LjY2NDkgMjEuNjEyMSAxNC4wMzQ0QzIyLjE0NyAxMi40MDQgMjIuMzQ0NyAxMC42ODM2IDIyLjE5NCA4Ljk3MTQ3QzIyLjA0MzMgNy4yNTkzNyAyMS41NDcxIDUuNTg5MSAyMC43MzM4IDQuMDU2MDNDMjAuMTA2NiAyLjg3Mzg0IDE5LjMwMDQgMS43OTEwOSAxOC4zNDQyIDAuODQzNTI2QzE3LjY5MDMgMC4xOTU1NDMgMTYuNjUwOCAwLjI5ODk0IDE2LjA4NjYgMC45NDMyNTJDMTUuNTA4MSAxLjYwMzggMTUuNjIzOCAyLjU2MTQ1IDE2LjIwMjQgMy4xNTc2MUMxNi44Njg4IDMuODQ0MzQgMTcuNDM0MiA0LjYxOTQ1IDE3Ljg4MDUgNS40NjA3QzE4LjQ5OTcgNi42Mjc4MSAxOC44Nzc0IDcuODk5MzcgMTguOTkyMSA5LjIwMjc3QzE5LjEwNjkgMTAuNTA2MiAxOC45NTYzIDExLjgxNTkgMTguNTQ5MiAxMy4wNTcxQzE4LjE0MiAxNC4yOTg0IDE3LjQ4NjIgMTUuNDQ2OSAxNi42MTkxIDE2LjQzN0MxNS43NTIgMTcuNDI3MiAxNC42OTA3IDE4LjIzOTYgMTMuNDk1NyAxOC44Mjc5QzEyLjMwMDcgMTkuNDE2MiAxMC45OTU0IDE5Ljc2ODggOS42NTQ0NiAxOS44NjU3QzguMzEzNDggMTkuOTYyNiA2Ljk2MzA1IDE5LjgwMTggNS42ODAyNCAxOS4zOTI1QzQuNzU1NjEgMTkuMDk3NSAzLjg3OTE3IDE4LjY3NzUgMy4wNzYzNyAxOC4xNDY1QzIuMzc5NDUgMTcuNjg1NiAxLjM4OTIxIDE3LjcyNjUgMC44MTA3NTMgMTguMzg3MVoiIGZpbGw9IiNGRjUwMzgiLz4KPC9zdmc+Cg==)}.base__icon__svg.square{width:20px;height:20px;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjYiIGhlaWdodD0iMjYiIHZpZXdCb3g9IjAgMCAyNiAyNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3QgeD0iNy43MzYzNSIgeT0iMS45MjI1NyIgd2lkdGg9IjE3IiBoZWlnaHQ9IjE3IiB0cmFuc2Zvcm09InJvdGF0ZSgyMCA3LjczNjM1IDEuOTIyNTcpIiBzdHJva2U9IiNGRjUwMzgiIHN0cm9rZS13aWR0aD0iMyIvPgo8L3N2Zz4K)}.base__icon__svg.arrow_next{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAiIGhlaWdodD0iMzAiIHZpZXdCb3g9IjAgMCAzMCAzMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEwIDYuMjVMMTguNzUgMTVMMTAgMjMuNzUiIHN0cm9rZT0iIzE2MTcyMCIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPC9zdmc+Cg==)}.base__icon__svg.arrow_prev{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAiIGhlaWdodD0iMzAiIHZpZXdCb3g9IjAgMCAzMCAzMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIwIDIzLjc1TDExLjI1IDE1TDIwIDYuMjUiIHN0cm9rZT0iIzE2MTcyMCIgc3Ryb2tlLXdpZHRoPSIzIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPC9zdmc+Cg==)}.base__icon__svg.icon-close{background-image:url(data:image/svg+xml;base64,Cjxzdmcgd2lkdGg9JzIwJyBoZWlnaHQ9JzIwJyB2aWV3Qm94PScwIDAgMjAgMjAnIGZpbGw9J25vbmUnIHhtbG5zPSdodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2Zyc+PHBhdGggZD0nTTIgMThMMTggMk0yIDJMMTggMTgnIHN0cm9rZT0nIzE2MTcyMCcgc3Ryb2tlLXdpZHRoPSczJyBzdHJva2UtbGluZWNhcD0ncm91bmQnIHN0cm9rZS1saW5lam9pbj0ncm91bmQnLz48L3N2Zz4K)}.base__icon__svg.icon__folder{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzk3XzIwMjAxKSI+CjxwYXRoIGQ9Ik02LjExMzk4IDQuMDAwMDJMNy40NDczMiA1LjMzMzM1SDEzLjMzNFYxMkgyLjY2NzMyVjQuMDAwMDJINi4xMTM5OFpNNi42NjczMiAyLjY2NjY5SDIuNjY3MzJDMS45MzM5OCAyLjY2NjY5IDEuMzQwNjUgMy4yNjY2OSAxLjM0MDY1IDQuMDAwMDJMMS4zMzM5OCAxMkMxLjMzMzk4IDEyLjczMzQgMS45MzM5OCAxMy4zMzM0IDIuNjY3MzIgMTMuMzMzNEgxMy4zMzRDMTQuMDY3MyAxMy4zMzM0IDE0LjY2NzMgMTIuNzMzNCAxNC42NjczIDEyVjUuMzMzMzVDMTQuNjY3MyA0LjYwMDAyIDE0LjA2NzMgNC4wMDAwMiAxMy4zMzQgNC4wMDAwMkg4LjAwMDY1TDYuNjY3MzIgMi42NjY2OVoiIGZpbGw9IiMxNjE3MjAiLz4KPC9nPgo8ZGVmcz4KPGNsaXBQYXRoIGlkPSJjbGlwMF85N18yMDIwMSI+CjxyZWN0IHdpZHRoPSIxNiIgaGVpZ2h0PSIxNiIgZmlsbD0id2hpdGUiLz4KPC9jbGlwUGF0aD4KPC9kZWZzPgo8L3N2Zz4K)}.base__icon__svg.icon__check{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTkiIGhlaWdodD0iMTgiIHZpZXdCb3g9IjAgMCAxOSAxOCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTQuMjUgOS41TDguNDUgMTMuNUwxNC43NSA0LjUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=)}.base__icon__svg.icon__check__circle{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEzLjMzMjcgNi40NjMzNFY3QzEzLjMzMiA4LjI1NzkyIDEyLjkyNDYgOS40ODE5IDEyLjE3MTUgMTAuNDg5NEMxMS40MTgzIDExLjQ5NjkgMTAuMzU5NiAxMi4yMzM5IDkuMTUzMzEgMTIuNTkwNkM3Ljk0NzAyIDEyLjk0NzMgNi42NTc3NSAxMi45MDQ0IDUuNDc3NzkgMTIuNDY4NUM0LjI5NzgzIDEyLjAzMjYgMy4yOTA0IDExLjIyNjkgMi42MDU3NCAxMC4xNzE2QzEuOTIxMDkgOS4xMTYzNiAxLjU5NTg5IDcuODY4MDQgMS42Nzg2NiA2LjYxMjg1QzEuNzYxNDMgNS4zNTc2NyAyLjI0NzcyIDQuMTYyODYgMy4wNjUwMSAzLjIwNjYzQzMuODgyMyAyLjI1MDQgNC45ODY4MSAxLjU4Mzk4IDYuMjEzNzkgMS4zMDY3NUM3LjQ0MDc4IDEuMDI5NTMgOC43MjQ1MSAxLjE1NjM3IDkuODczNTIgMS42NjgzNE0xMy4zMzI3IDIuMzMzMzRMNy40OTkzNSA4LjE3MjVMNS43NDkzNSA2LjQyMjUiIHN0cm9rZT0iI0ZGNTAzOCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=)}.base__icon__svg.icon__save__money{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iOTAiIGhlaWdodD0iOTAiIHZpZXdCb3g9IjAgMCA5MCA5MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjkwIiBoZWlnaHQ9IjkwIiByeD0iNDUiIGZpbGw9IiMxNjE3MjAiLz4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzk0Ml8xOTgyOSkiPgo8cGF0aCBkPSJNMzQuNTQzIDM0LjU0NDlWMzcuMzA1M0MzNS4wMjY0IDM3LjAyODQgMzUuMzE1IDM2LjUzODggMzUuMzkzNCAzNi4wNzMxQzM1LjQ0OTggMzUuNzM3IDM1LjQ3MjkgMzQuOTM2NSAzNC41NDMgMzQuNTQ0OVoiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0zMi4zNjY5IDMwLjg5NDZDMzIuMjk4MyAzMS4yNTg5IDMyLjM4NTEgMzEuNTk3MyAzMi41ODg0IDMxLjc1NjZDMzIuNjYgMzEuODEyNyAzMi43Mzg5IDMxLjg2NzkgMzIuODIzNCAzMS45MjIxVjMwLjEyNUMzMi41NjEyIDMwLjMyNjEgMzIuNDE2NyAzMC42MzA2IDMyLjM2NjkgMzAuODk0NloiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0zMy43NDIyIDIzQzI3LjgxODkgMjMgMjMgMjcuODE4OSAyMyAzMy43NDIyQzIzIDM5LjY2NTQgMjcuODE4OSA0NC40ODQ0IDMzLjc0MjIgNDQuNDg0NEMzOS42NjU0IDQ0LjQ4NDQgNDQuNDg0NCAzOS42NjU0IDQ0LjQ4NDQgMzMuNzQyMkM0NC40ODQ0IDI3LjgxODkgMzkuNjY1NCAyMyAzMy43NDIyIDIzWk0zNy4wODc2IDM2LjM1NzhDMzYuODg1NCAzNy41NjA1IDM1Ljk3MDIgMzguNzgwMiAzNC41NDIzIDM5LjE0MjRWMzkuNzU3OEMzNC41NDIzIDQwLjIzMjQgMzQuMTU3NCA0MC42MTcyIDMzLjY4MjkgNDAuNjE3MkMzMy4yMDgzIDQwLjYxNzIgMzIuODIzNSA0MC4yMzI0IDMyLjgyMzUgMzkuNzU3OFYzOS4yMjQ4QzMyLjEyOTcgMzkuMTY0OCAzMS41NTQ1IDM4Ljk3NzQgMzAuNzM5MSAzOC40NDRDMzAuMzQxOSAzOC4xODQyIDMwLjIzMDYgMzcuNjUxNiAzMC40OTA0IDM3LjI1NDRDMzAuNzUwMSAzNi44NTczIDMxLjI4MjggMzYuNzQ1NyAzMS42OCAzNy4wMDU3QzMyLjE0NDEgMzcuMzA5MiAzMi40MzUyIDM3LjQ0MDkgMzIuODIzNSAzNy40OTU1VjMzLjg2NjNDMzIuMjc0NiAzMy42MTQ3IDMxLjg2NDQgMzMuMzcyNyAzMS41Mjc4IDMzLjEwODZDMzAuODE0NiAzMi41NDkyIDMwLjQ4ODkgMzEuNTc4OCAzMC42Nzc5IDMwLjU3NThDMzAuODgzOCAyOS40ODI5IDMxLjY0NDYgMjguNjEzMyAzMi42NjMyIDI4LjMwNjVDMzIuNzE3MiAyOC4yOTAyIDMyLjc3MDYgMjguMjc1NCAzMi44MjM1IDI4LjI2MTNWMjcuNzI2NkMzMi44MjM1IDI3LjI1MiAzMy4yMDgzIDI2Ljg2NzIgMzMuNjgyOSAyNi44NjcyQzM0LjE1NzQgMjYuODY3MiAzNC41NDIzIDI3LjI1MiAzNC41NDIzIDI3LjcyNjZWMjguMTY3MkMzNS4zNzY2IDI4LjMxMTYgMzUuOTY2MyAyOC43MjI0IDM2LjI1MiAyOS4wNTAzQzM2LjU2MzggMjkuNDA4MiAzNi41MjYzIDI5Ljk1MTEgMzYuMTY4NSAzMC4yNjI4QzM1LjgxMjUgMzAuNTcyNyAzNS4yNzM2IDMwLjUzNzcgMzQuOTYxIDMwLjE4NUMzNC45NDE0IDMwLjE2NTEgMzQuODA0OCAzMC4wMzM2IDM0LjU0MjMgMjkuOTM2OFYzMi43MTM2QzM0LjY5NDggMzIuNzcwMiAzNC44NDczIDMyLjgyNTEgMzQuOTk2OSAzMi44NzgxQzM2LjUwNzUgMzMuNDEyIDM3LjM0NzcgMzQuODEwNSAzNy4wODc2IDM2LjM1NzhaIiBmaWxsPSJ3aGl0ZSIvPgo8cGF0aCBkPSJNNjUuOTI2OCA0Mi4wOTYzTDYxLjQ0NDYgNDEuMzM1MUM2MC44ODEzIDQwLjQ1OTUgNjAuMjE2NSAzOS42NTI0IDU5LjQ1OTMgMzguOTI1MUM1OS44OTQ3IDM2Ljc0NzUgNjEuMDY3OSAzNC44MTA2IDYyLjgwODEgMzMuNDE4NEw2My4wNzg3IDMzLjIwMkM2My41MDYyIDMyLjg2IDYzLjY3MSAzMi4yODUzIDYzLjQ4OTggMzEuNzY4NkM2My4zMDg2IDMxLjI1MiA2Mi44MjA5IDMwLjkwNjIgNjIuMjczNCAzMC45MDYySDU4LjgzNTlDNTUuNzk0MyAzMC45MDYyIDUzLjAxMDcgMzIuNjI1OSA1MS42MTQ0IDM1LjI3NzJDNTEuMTUxNyAzNS4yMjggNTAuNjkyOCAzNS4yMDMxIDUwLjI0MjIgMzUuMjAzMUg0Ni45ODIxQzQ2LjI1MjEgNDEuODYzMiA0MC41OTM0IDQ3LjA2MjUgMzMuNzQyMiA0Ny4wNjI1QzI5Ljk5OTUgNDcuMDYyNSAyNi42MTMyIDQ1LjUxMDQgMjQuMTkxMSA0My4wMTY3QzIzLjQxMjIgNDQuNzMyNiAyMyA0Ni42MDgyIDIzIDQ4LjUyMzRDMjMgNTIuNjM5MyAyNC45MTU1IDU2LjUyMTEgMjguMTU2MiA1OS4wNFY2NS43MTA5QzI4LjE1NjIgNjYuNDIyOCAyOC43MzM0IDY3IDI5LjQ0NTMgNjdIMzQuNjAxNkMzNS4xNTY0IDY3IDM1LjY0OSA2Ni42NDQ5IDM1LjgyNDUgNjYuMTE4NUwzNy4yNDk1IDYxLjg0MzhINDkuMzEzMUw1MC43MzggNjYuMTE4NUM1MC45MTM1IDY2LjY0NDkgNTEuNDA2MSA2NyA1MS45NjA5IDY3SDU3LjExNzJDNTcuODI5MSA2NyA1OC40MDYyIDY2LjQyMjggNTguNDA2MiA2NS43MTA5VjU5LjA0MDFDNjAuMTc4OSA1Ny42NjMzIDYxLjU2NTMgNTUuODc0NCA2Mi40NTc0IDUzLjgxMDdMNjYuMTk1IDUyLjI5NjNDNjYuNjgxNiA1Mi4wOTkgNjcgNTEuNjI2NiA2NyA1MS4xMDE2VjQzLjM2NzJDNjcgNDIuNzM4NiA2Ni41NDY2IDQyLjIwMTYgNjUuOTI2OCA0Mi4wOTYzWk01NS44MjgxIDQ1LjA4NTlDNTUuMTE2MiA0NS4wODU5IDU0LjUzOTEgNDQuNTA4OCA1NC41MzkxIDQzLjc5NjlDNTQuNTM5MSA0My4wODUgNTUuMTE2MiA0Mi41MDc4IDU1LjgyODEgNDIuNTA3OEM1Ni41NCA0Mi41MDc4IDU3LjExNzIgNDMuMDg1IDU3LjExNzIgNDMuNzk2OUM1Ny4xMTcyIDQ0LjUwODggNTYuNTQgNDUuMDg1OSA1NS44MjgxIDQ1LjA4NTlaIiBmaWxsPSJ3aGl0ZSIvPgo8L2c+CjxkZWZzPgo8Y2xpcFBhdGggaWQ9ImNsaXAwXzk0Ml8xOTgyOSI+CjxyZWN0IHdpZHRoPSI0NCIgaGVpZ2h0PSI0NCIgZmlsbD0id2hpdGUiIHRyYW5zZm9ybT0idHJhbnNsYXRlKDIzIDIzKSIvPgo8L2NsaXBQYXRoPgo8L2RlZnM+Cjwvc3ZnPgo=)}.base__icon__svg.icon__premium{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iOTAiIGhlaWdodD0iOTAiIHZpZXdCb3g9IjAgMCA5MCA5MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjkwIiBoZWlnaHQ9IjkwIiByeD0iNDUiIGZpbGw9IiMxNjE3MjAiLz4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzk0Ml8xOTg0MykiPgo8cGF0aCBkPSJNNjMuNTYyNSAzNC4xMjg5QzYxLjM2MjcgMzQuMTI4OSA1OS43MTI4IDM2LjE3NTcgNjAuMjE0NCAzOC4zNDQxTDUxLjcxMTEgNDIuMDM1M0w0Ny4yNDEyIDM0LjU4NTZDNDcuOTczNCAzMy45NTUyIDQ4LjQzNzUgMzMuMDIyMyA0OC40Mzc1IDMxLjk4MDVDNDguNDM3NSAzMC4wODE5IDQ2Ljg5ODQgMjguNTQzIDQ1IDI4LjU0M0M0My4xMDE2IDI4LjU0MyA0MS41NjI1IDMwLjA4MTkgNDEuNTYyNSAzMS45ODA1QzQxLjU2MjUgMzMuMDIyMyA0Mi4wMjY2IDMzLjk1NTIgNDIuNzU4NyAzNC41ODU2TDM4LjI4ODggNDIuMDM1M0wyOS43ODU2IDM4LjM0NDFDMzAuMjg3NCAzNi4xNzUyIDI4LjYzNyAzNC4xMjg5IDI2LjQzNzUgMzQuMTI4OUMyNC41MzkxIDM0LjEyODkgMjMgMzUuNjY3OSAyMyAzNy41NjY0QzIzIDM5LjY2NjUgMjQuODY4IDQxLjI3OTggMjYuOTU0NCA0MC45NjUxTDMwLjI2MDMgNTQuMjM4M0gzNi44MzU5VjUxLjkxOEMzNi44MzU5IDUxLjIwNjEgMzcuNDEzMSA1MC42Mjg5IDM4LjEyNSA1MC42Mjg5QzM4LjgzNjkgNTAuNjI4OSAzOS40MTQxIDUxLjIwNjEgMzkuNDE0MSA1MS45MThWNTQuMjM4M0g0My43MTA5VjQ5Ljg1NTVDNDMuNzEwOSA0OS4xNDM2IDQ0LjI4ODEgNDguNTY2NCA0NSA0OC41NjY0QzQ1LjcxMTkgNDguNTY2NCA0Ni4yODkxIDQ5LjE0MzYgNDYuMjg5MSA0OS44NTU1VjU0LjIzODNINTAuNTg1OVY1MS45MThDNTAuNTg1OSA1MS4yMDYxIDUxLjE2MzEgNTAuNjI4OSA1MS44NzUgNTAuNjI4OUM1Mi41ODY5IDUwLjYyODkgNTMuMTY0MSA1MS4yMDYxIDUzLjE2NDEgNTEuOTE4VjU0LjIzODNINTkuNzM5OEw2My4wNDU3IDQwLjk2NTFDNjUuMTMwNCA0MS4yNzk2IDY3IDM5LjY2NzkgNjcgMzcuNTY2NEM2NyAzNS42Njc5IDY1LjQ2MDkgMzQuMTI4OSA2My41NjI1IDM0LjEyODlaIiBmaWxsPSJ3aGl0ZSIvPgo8cGF0aCBkPSJNMzAuNjQ4NCA2MC4xNjhDMzAuNjQ4NCA2MC44Nzk5IDMxLjIyNTYgNjEuNDU3IDMxLjkzNzUgNjEuNDU3SDU4LjA2MjVDNTguNzc0NCA2MS40NTcgNTkuMzUxNiA2MC44Nzk5IDU5LjM1MTYgNjAuMTY4VjU2LjgxNjRIMzAuNjQ4NFY2MC4xNjhaIiBmaWxsPSJ3aGl0ZSIvPgo8L2c+CjxkZWZzPgo8Y2xpcFBhdGggaWQ9ImNsaXAwXzk0Ml8xOTg0MyI+CjxyZWN0IHdpZHRoPSI0NCIgaGVpZ2h0PSI0NCIgZmlsbD0id2hpdGUiIHRyYW5zZm9ybT0idHJhbnNsYXRlKDIzIDIzKSIvPgo8L2NsaXBQYXRoPgo8L2RlZnM+Cjwvc3ZnPgo=)}.base__icon__svg.icon__save__time{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iOTAiIGhlaWdodD0iOTAiIHZpZXdCb3g9IjAgMCA5MCA5MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjkwIiBoZWlnaHQ9IjkwIiByeD0iNDUiIGZpbGw9IiMxNjE3MjAiLz4KPHBhdGggZD0iTTYwLjEzNDQgNDguMDExTDQ4Ljg0ODQgNTIuNTMzNkw0OC44ODk2IDUyLjU4MTdDNDkuNTc5NCA1My4zNTMgNDkuOTM0OCA1NC4zNjY2IDQ5Ljg3NzcgNTUuMzk5N0M0OS44MjA2IDU2LjQzMjkgNDkuMzU1NiA1Ny40MDExIDQ4LjU4NDkgNTguMDkxN0M0Ny44MTQzIDU4Ljc4MjIgNDYuODAxIDU5LjEzODQgNDUuNzY3OCA1OS4wODIyQzQ0LjczNDYgNTkuMDI2IDQzLjc2NTkgNTguNTYxOCA0My4wNzQ4IDU3Ljc5MThMMzcuNjc5MiA1MS43NjM4QzM3LjYxODMgNTEuNjk2NiAzNy41NzEyIDUxLjYxODEgMzcuNTQwNyA1MS41MzI3QzM3LjUxMDMgNTEuNDQ3MyAzNy40OTY5IDUxLjM1NjcgMzcuNTAxNiA1MS4yNjYxQzM3LjUwNjIgNTEuMTc1NiAzNy41Mjg2IDUxLjA4NjggMzcuNTY3NiA1MS4wMDVDMzcuNjA2NiA1MC45MjMxIDM3LjY2MTQgNTAuODQ5OCAzNy43Mjg5IDUwLjc4OTFDMzcuNzk2MyA1MC43Mjg1IDM3Ljg3NSA1MC42ODE4IDM3Ljk2MDUgNTAuNjUxNkMzOC4wNDYxIDUwLjYyMTUgMzguMTM2NyA1MC42MDg2IDM4LjIyNzIgNTAuNjEzNkMzOC4zMTc4IDUwLjYxODYgMzguNDA2NCA1MC42NDE0IDM4LjQ4ODEgNTAuNjgwN0MzOC41Njk4IDUwLjcyMDEgMzguNjQzIDUwLjc3NTEgMzguNzAzMyA1MC44NDI4TDQ0LjA5ODkgNTYuODcwN0M0NC41NDY0IDU3LjM3MDIgNDUuMTc0MSA1Ny42NzE0IDQ1Ljg0MzcgNTcuNzA4MkM0Ni41MTMzIDU3Ljc0NDkgNDcuMTcwMSA1Ny41MTQxIDQ3LjY2OTYgNTcuMDY2NkM0OC4xNjkxIDU2LjYxOTEgNDguNDcwMyA1NS45OTE0IDQ4LjUwNzEgNTUuMzIxOEM0OC41NDM4IDU0LjY1MjIgNDguMzEzIDUzLjk5NTQgNDcuODY1NSA1My40OTU5TDQxLjY3OTUgNDYuNTg4MkM0MS4zOTA1IDQ2LjI2NDkgNDEuMDM2OCA0Ni4wMDYxIDQwLjY0MTMgNDUuODI4NUM0MC4yNDU4IDQ1LjY1MDggMzkuODE3NCA0NS41NTg0IDM5LjM4MzggNDUuNTU3MkgzMy41NTUyVjQyLjQwMjNDMzMuNTU1MyA0Mi4yMTQ1IDMzLjUxODQgNDIuMDI4NSAzMy40NDY2IDQxLjg1NUMzMy4zNzQ5IDQxLjY4MTUgMzMuMjY5NiA0MS41MjM4IDMzLjEzNjggNDEuMzkxMUMzMy4wMDQgNDEuMjU4MyAzMi44NDYzIDQxLjE1MyAzMi42NzI4IDQxLjA4MTJDMzIuNDk5MyA0MS4wMDk0IDMyLjMxMzMgNDAuOTcyNSAzMi4xMjU2IDQwLjk3MjdIMjcuMTkwNUMyNi44MTA1IDQwLjk3MjEgMjYuNDQ1OCA0MS4xMjIzIDI2LjE3NjUgNDEuMzkwM0MyNS45MDcyIDQxLjY1ODQgMjUuNzU1MiA0Mi4wMjIzIDI1Ljc1MzkgNDIuNDAyM1Y1OC4yMzg1QzI1Ljc1MzggNTguNDI3MiAyNS43OTA5IDU4LjYxNCAyNS44NjMxIDU4Ljc4ODRDMjUuOTM1MyA1OC45NjI3IDI2LjA0MTEgNTkuMTIxMSAyNi4xNzQ1IDU5LjI1NDVDMjYuMzA3OSA1OS4zODc5IDI2LjQ2NjMgNTkuNDkzNyAyNi42NDA2IDU5LjU2NTlDMjYuODE0OSA1OS42MzggMjcuMDAxOCA1OS42NzUxIDI3LjE5MDUgNTkuNjc1SDMyLjEyNTVDMzIuMzEzOCA1OS42NzUgMzIuNTAwMyA1OS42Mzc4IDMyLjY3NDIgNTkuNTY1NUMzMi44NDggNTkuNDkzMiAzMy4wMDU5IDU5LjM4NzMgMzMuMTM4OCA1OS4yNTM4QzMzLjI3MTYgNTkuMTIwMyAzMy4zNzY4IDU4Ljk2MTkgMzMuNDQ4MiA1OC43ODc3QzMzLjUxOTcgNTguNjEzNSAzMy41NTYgNTguNDI2OCAzMy41NTUyIDU4LjIzODVWNTcuMDI4OEwzOS4wNjA4IDYxLjY3NTJDNDAuMDQ2MiA2Mi42MjE5IDQxLjMxMDMgNjMuMjI2IDQyLjY2NTkgNjMuMzk4MUM0NC4wMjE0IDYzLjU3MDIgNDUuMzk2NCA2My4zMDEgNDYuNTg3MSA2Mi42MzA2TDYyLjczMjYgNTMuMzk5N0M2My4xMzQzIDUzLjE3MjQgNjMuNDc3NiA1Mi44NTQ3IDYzLjczNTMgNTIuNDcxN0M2My45OTMgNTIuMDg4OCA2NC4xNTggNTEuNjUxMSA2NC4yMTcyIDUxLjE5MzNDNjQuMjgwMSA1MC42NzYgNjQuMjA4MSA1MC4xNTEzIDY0LjAwODEgNDkuNjcwMUM2My44MDgyIDQ5LjE4ODkgNjMuNDg3MSA0OC43Njc2IDYzLjA3NjEgNDguNDQ3MkM2Mi42NjUxIDQ4LjEyNjkgNjIuMTc4MiA0Ny45MTgzIDYxLjY2MjcgNDcuODQxOUM2MS4xNDcyIDQ3Ljc2NTQgNjAuNjIwNyA0Ny44MjM3IDYwLjEzNDQgNDguMDExWiIgZmlsbD0id2hpdGUiLz4KPHBhdGggZD0iTTUxLjQyNzMgNDcuOTA3M0M1My41Mzk4IDQ3LjkwNzMgNTUuNjA0OSA0Ny4yODA5IDU3LjM2MTQgNDYuMTA3MkM1OS4xMTggNDQuOTMzNiA2MC40ODcgNDMuMjY1NCA2MS4yOTU0IDQxLjMxMzdDNjIuMTAzOSAzOS4zNjE5IDYyLjMxNTQgMzcuMjE0MyA2MS45MDMzIDM1LjE0MjNDNjEuNDkxMSAzMy4wNzA0IDYwLjQ3MzkgMzEuMTY3MiA1OC45ODAxIDI5LjY3MzRDNTcuNDg2MyAyOC4xNzk2IDU1LjU4MzEgMjcuMTYyMyA1My41MTExIDI2Ljc1MDJDNTEuNDM5MiAyNi4zMzggNDkuMjkxNSAyNi41NDk1IDQ3LjMzOTggMjcuMzU4QzQ1LjM4OCAyOC4xNjY0IDQzLjcxOTkgMjkuNTM1NSA0Mi41NDYyIDMxLjI5MkM0MS4zNzI1IDMzLjA0ODUgNDAuNzQ2MSAzNS4xMTM2IDQwLjc0NjEgMzcuMjI2MUM0MC43NDk4IDQwLjA1NzggNDEuODc2MyA0Mi43NzI1IDQzLjg3ODYgNDQuNzc0OEM0NS44ODA5IDQ2Ljc3NzEgNDguNTk1NiA0Ny45MDM2IDUxLjQyNzMgNDcuOTA3M1pNNTAuNzQgMzAuMTk0N0M1MC43NDA1IDMwLjAxMjcgNTAuODEzMiAyOS44Mzg1IDUwLjk0MiAyOS43MUM1MS4wNzA5IDI5LjU4MTYgNTEuMjQ1NCAyOS41MDk1IDUxLjQyNzMgMjkuNTA5NUM1MS42MDkyIDI5LjUwOTUgNTEuNzgzNyAyOS41ODE2IDUxLjkxMjUgMjkuNzFDNTIuMDQxNCAyOS44Mzg1IDUyLjExNDEgMzAuMDEyNyA1Mi4xMTQ2IDMwLjE5NDdWMzYuNTM4OEg1Ni4wMDVDNTYuMTg3MyAzNi41Mzg4IDU2LjM2MjEgMzYuNjExMiA1Ni40OTEgMzYuNzQwMUM1Ni42MTk5IDM2Ljg2OSA1Ni42OTIzIDM3LjA0MzggNTYuNjkyMyAzNy4yMjYxQzU2LjY5MjMgMzcuNDA4NCA1Ni42MTk5IDM3LjU4MzMgNTYuNDkxIDM3LjcxMjJDNTYuMzYyMSAzNy44NDExIDU2LjE4NzMgMzcuOTEzNSA1Ni4wMDUgMzcuOTEzNUg1MS40MjczQzUxLjMzNjkgMzcuOTEzOCA1MS4yNDc0IDM3Ljg5NjIgNTEuMTYzOSAzNy44NjE4QzUxLjA4MDMgMzcuODI3NCA1MS4wMDQ0IDM3Ljc3NjcgNTAuOTQwNiAzNy43MTI5QzUwLjg3NjcgMzcuNjQ5IDUwLjgyNiAzNy41NzMxIDUwLjc5MTYgMzcuNDg5NUM1MC43NTcyIDM3LjQwNiA1MC43Mzk2IDM3LjMxNjUgNTAuNzM5OSAzNy4yMjYxTDUwLjc0IDMwLjE5NDdaIiBmaWxsPSJ3aGl0ZSIvPgo8L3N2Zz4K)}.base__icon__svg.icon__badge{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iOTAiIGhlaWdodD0iOTAiIHZpZXdCb3g9IjAgMCA5MCA5MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjkwIiBoZWlnaHQ9IjkwIiByeD0iNDUiIGZpbGw9IiMxNjE3MjAiLz4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzk0Ml8xOTgxNikiPgo8bWFzayBpZD0ibWFzazBfOTQyXzE5ODE2IiBzdHlsZT0ibWFzay10eXBlOmx1bWluYW5jZSIgbWFza1VuaXRzPSJ1c2VyU3BhY2VPblVzZSIgeD0iMjMiIHk9IjIzIiB3aWR0aD0iNDQiIGhlaWdodD0iNDQiPgo8cGF0aCBkPSJNMjMgMjNINjdWNjdIMjNWMjNaIiBmaWxsPSJ3aGl0ZSIvPgo8L21hc2s+CjxnIG1hc2s9InVybCgjbWFzazBfOTQyXzE5ODE2KSI+CjxwYXRoIGZpbGwtcnVsZT0iZXZlbm9kZCIgY2xpcC1ydWxlPSJldmVub2RkIiBkPSJNNTQuNjI1IDQwLjg3NUM1NC42MjUgNDYuMTkwOCA1MC4zMTU4IDUwLjUgNDUgNTAuNUMzOS42ODQyIDUwLjUgMzUuMzc1IDQ2LjE5MDggMzUuMzc1IDQwLjg3NUMzNS4zNzUgMzUuNTU5MyAzOS42ODQyIDMxLjI1IDQ1IDMxLjI1QzUwLjMxNTggMzEuMjUgNTQuNjI1IDM1LjU1OTMgNTQuNjI1IDQwLjg3NVpNNTAuMDU0MSAzOS4xMzg2TDQ0LjA1NDEgNDQuNjM4NkM0My41Mjg1IDQ1LjEyMDUgNDIuNzIxNiA0NS4xMjA1IDQyLjE5NTggNDQuNjM4NkwzOS45NDU5IDQyLjU3NjFDMzkuMzg2MSA0Mi4wNjMgMzkuMzQ4MyA0MS4xOTMyIDM5Ljg2MTUgNDAuNjMzNEM0MC4zNzQ1IDQwLjA3MzYgNDEuMjQ0MyA0MC4wMzU4IDQxLjgwNDEgNDAuNTQ4OUw0My4xMjUxIDQxLjc1OTdMNDguMTk1OSAzNy4xMTE0QzQ4Ljc1NTcgMzYuNTk4MyA0OS42MjU1IDM2LjYzNjEgNTAuMTM4NiAzNy4xOTU5QzUwLjY1MTggMzcuNzU1NyA1MC42MTM4IDM4LjYyNTUgNTAuMDU0MSAzOS4xMzg2WiIgZmlsbD0id2hpdGUiLz4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00NSAyM0MzNS4xMjc5IDIzIDI3LjEyNSAzMS4wMDI5IDI3LjEyNSA0MC44NzVDMjcuMTI1IDQ3LjIwMzMgMzAuNDEzNiA1Mi43NjM1IDM1LjM3NSA1NS45NFY2NS42MjVDMzUuMzc1IDY2LjEwMTYgMzUuNjIxNyA2Ni41NDQxIDM2LjAyNzEgNjYuNzk0N0MzNi40MzI1IDY3LjA0NTIgMzYuOTM4NyA2Ny4wNjc5IDM3LjM2NDkgNjYuODU0OEw0NSA2My4wMzczTDUyLjYzNTEgNjYuODU0OEM1My4wNjEzIDY3LjA2NzkgNTMuNTY3NSA2Ny4wNDUyIDUzLjk3MjggNjYuNzk0N0M1NC4zNzgyIDY2LjU0NDEgNTQuNjI1IDY2LjEwMTYgNTQuNjI1IDY1LjYyNVY1NS45NEM1OS41ODY0IDUyLjc2MzUgNjIuODc1IDQ3LjIwMzMgNjIuODc1IDQwLjg3NUM2Mi44NzUgMzEuMDAyOSA1NC44NzIxIDIzIDQ1IDIzWk00NSA1My4yNUM1MS44MzQ2IDUzLjI1IDU3LjM3NSA0Ny43MDk2IDU3LjM3NSA0MC44NzVDNTcuMzc1IDM0LjA0MDUgNTEuODM0NiAyOC41IDQ1IDI4LjVDMzguMTY1NCAyOC41IDMyLjYyNSAzNC4wNDA1IDMyLjYyNSA0MC44NzVDMzIuNjI1IDQ3LjcwOTYgMzguMTY1NCA1My4yNSA0NSA1My4yNVoiIGZpbGw9IndoaXRlIi8+CjwvZz4KPC9nPgo8ZGVmcz4KPGNsaXBQYXRoIGlkPSJjbGlwMF85NDJfMTk4MTYiPgo8cmVjdCB3aWR0aD0iNDQiIGhlaWdodD0iNDQiIGZpbGw9IndoaXRlIiB0cmFuc2Zvcm09InRyYW5zbGF0ZSgyMyAyMykiLz4KPC9jbGlwUGF0aD4KPC9kZWZzPgo8L3N2Zz4K)}.base__icon__svg.icon__star{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTcuNjU4NzQgMS41NjAyNUM3LjY4NjQ2IDEuNDkzMzMgNy43MzM2NiAxLjQzNjA4IDcuNzk0MzQgMS4zOTU3OUM3Ljg1NTAyIDEuMzU1NSA3LjkyNjQ0IDEuMzMzOTggNy45OTk1MSAxLjMzMzk4QzguMDcyNTggMS4zMzM5OCA4LjE0NCAxLjM1NTUgOC4yMDQ2OCAxLjM5NTc5QzguMjY1MzcgMS40MzYwOCA4LjMxMjU3IDEuNDkzMzMgOC4zNDAyOSAxLjU2MDI1TDkuNzMyODYgNC44NzU0NEM5Ljc1ODkzIDQuOTM3NDcgOS44MDE3OCA0Ljk5MTE4IDkuODU2NyA1LjAzMDY3QzkuOTExNjIgNS4wNzAxNSA5Ljk3NjQ4IDUuMDkzODcgMTAuMDQ0MSA1LjA5OTIyTDEzLjY2MDMgNS4zODU5MkMxMy45ODczIDUuNDExODYgMTQuMTE5NiA1LjgxNTk2IDEzLjg3MDYgNi4wMjY3N0wxMS4xMTU2IDguMzYzMTdDMTEuMDY0MSA4LjQwNjc1IDExLjAyNTggOC40NjM1MiAxMS4wMDQ3IDguNTI3MjVDMTAuOTgzNyA4LjU5MDk3IDEwLjk4MDggOC42NTkyIDEwLjk5NjMgOC43MjQ0NkwxMS44Mzg0IDEyLjIxNzRDMTEuODU1NCAxMi4yODc1IDExLjg1MDkgMTIuMzYwOSAxMS44MjU3IDEyLjQyODVDMTEuODAwNSAxMi40OTYxIDExLjc1NTYgMTIuNTU0OCAxMS42OTY2IDEyLjU5NzFDMTEuNjM3NyAxMi42Mzk0IDExLjU2NzUgMTIuNjYzNSAxMS40OTQ4IDEyLjY2NjRDMTEuNDIyIDEyLjY2OTIgMTEuMzUwMSAxMi42NTA3IDExLjI4OCAxMi42MTNMOC4xOTE1MyAxMC43NDE3QzguMTMzNjggMTAuNzA2OCA4LjA2NzI1IDEwLjY4ODQgNy45OTk1MSAxMC42ODg0QzcuOTMxNzcgMTAuNjg4NCA3Ljg2NTM0IDEwLjcwNjggNy44MDc1IDEwLjc0MTdMNC43MTEwNiAxMi42MTM3QzQuNjQ4OTcgMTIuNjUxMyA0LjU3NzAyIDEyLjY2OTkgNC41MDQyOCAxMi42NjdDNC40MzE1NCAxMi42NjQyIDQuMzYxMjggMTIuNjQwMSA0LjMwMjM4IDEyLjU5NzdDNC4yNDM0NyAxMi41NTU0IDQuMTk4NTcgMTIuNDk2NyA0LjE3MzMzIDEyLjQyOTJDNC4xNDgxIDEyLjM2MTYgNC4xNDM2NiAxMi4yODgxIDQuMTYwNTggMTIuMjE4TDUuMDAyNjkgOC43MjQ0NkM1LjAxODMgOC42NTkyMSA1LjAxNTQzIDguNTkwOTUgNC45OTQzOSA4LjUyNzIxQzQuOTczMzUgOC40NjM0NyA0LjkzNDk1IDguNDA2NzEgNC44ODM0MSA4LjM2MzE3TDIuMTI4NCA2LjAyNjc3QzIuMDczMjMgNS45Nzk4MiAyLjAzMzMyIDUuOTE3NzYgMi4wMTM2OSA1Ljg0ODQyQzEuOTk0MDUgNS43NzkwNyAxLjk5NTU3IDUuNzA1NTMgMi4wMTgwNiA1LjYzNzAzQzIuMDQwNTQgNS41Njg1NCAyLjA4Mjk4IDUuNTA4MTYgMi4xNDAwNSA1LjQ2MzQ3QzIuMTk3MTEgNS40MTg3OSAyLjI2NjI1IDUuMzkxODEgMi4zMzg3NiA1LjM4NTkyTDUuOTU0ODggNS4wOTkyMkM2LjAyMjU0IDUuMDkzODcgNi4wODc0IDUuMDcwMTUgNi4xNDIzMiA1LjAzMDY3QzYuMTk3MjQgNC45OTExOCA2LjI0MDEgNC45Mzc0NyA2LjI2NjE2IDQuODc1NDRMNy42NTg3NCAxLjU2MDI1WiIgc3Ryb2tlPSIjRkY1MDM4IiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8L3N2Zz4K)}.base__icon__svg.icon__eye{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIuMDM2MTMgMTIuMzIyQzEuOTY3MTIgMTIuMTE0NiAxLjk2NzEyIDExLjg5MDQgMi4wMzYxMyAxMS42ODNDMy40MjMxMyA3LjUxIDcuMzYwMTMgNC41IDEyLjAwMDEgNC41QzE2LjYzODEgNC41IDIwLjU3MzEgNy41MDcgMjEuOTYzMSAxMS42NzhDMjIuMDMzMSAxMS44ODUgMjIuMDMzMSAxMi4xMDkgMjEuOTYzMSAxMi4zMTdDMjAuNTc3MSAxNi40OSAxNi42NDAxIDE5LjUgMTIuMDAwMSAxOS41QzcuMzYyMTMgMTkuNSAzLjQyNjEzIDE2LjQ5MyAyLjAzNjEzIDEyLjMyMloiIHN0cm9rZT0iI0E2QUVCQSIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTE1IDEyQzE1IDEyLjc5NTYgMTQuNjgzOSAxMy41NTg3IDE0LjEyMTMgMTQuMTIxM0MxMy41NTg3IDE0LjY4MzkgMTIuNzk1NiAxNSAxMiAxNUMxMS4yMDQ0IDE1IDEwLjQ0MTMgMTQuNjgzOSA5Ljg3ODY4IDE0LjEyMTNDOS4zMTYwNyAxMy41NTg3IDkgMTIuNzk1NiA5IDEyQzkgMTEuMjA0NCA5LjMxNjA3IDEwLjQ0MTMgOS44Nzg2OCA5Ljg3ODY4QzEwLjQ0MTMgOS4zMTYwNyAxMS4yMDQ0IDkgMTIgOUMxMi43OTU2IDkgMTMuNTU4NyA5LjMxNjA3IDE0LjEyMTMgOS44Nzg2OEMxNC42ODM5IDEwLjQ0MTMgMTUgMTEuMjA0NCAxNSAxMloiIHN0cm9rZT0iI0E2QUVCQSIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPC9zdmc+Cg==)}.base__icon__svg.icon__eye__off{background-image:url(data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB3aWR0aD0iMjRweCIgaGVpZ2h0PSIyNHB4IiB2aWV3Qm94PSIwIDAgMjQgMjQiIHZlcnNpb249IjEuMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayI+CiAgICA8ZyBpZD0iQXRvbV9JY29ucyIgc3Ryb2tlPSJub25lIiBzdHJva2Utd2lkdGg9IjEiIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCI+CiAgICAgICAgPGcgaWQ9IjEpLUljb24vMSktMjQvMSktT3V0bGluZS9leWUtb2ZmLW91dGxpbmUtRjA2RDEiIGZpbGw9IiM4RjlCQjMiPgogICAgICAgICAgICA8cGF0aCBkPSJNMTguNzQwNDI1NSwyMiBMMjAuMDA0MjU1MywyMC43MzQzNzUgTDMuMjkzNjE3MDIsNCBMMi4wMjk3ODcyMyw1LjI2NTYyNSBMNC4xODI5Nzg3Miw3LjQ2ODc1IEMyLjc0NzUxNzczLDguNzE4NzUgMS42ODY1MjQ4MiwxMC4yMzQzNzUgMSwxMi4wMTU2MjUgQzEuODczNzU4ODcsMTQuMjM0Mzc1IDMuMzA5MjE5ODYsMTYuMDM5MDYyNSA1LjMwNjM4Mjk4LDE3LjQyOTY4NzUgQzcuMzAzNTQ2MSwxOC44MjAzMTI1IDkuNTM0NzUxNzcsMTkuNTE1NjI1IDEyLDE5LjUxNTYyNSBDMTMuMjQ4MjI3LDE5LjUxNTYyNSAxNC40NjUyNDgyLDE5LjMyODEyNSAxNS42NTEwNjM4LDE4Ljk1MzEyNSBMMTUuNjUxMDYzOCwxOC45NTMxMjUgTDE4Ljc0MDQyNTUsMjIgWiBNMTguOTc0NDY4MSwxNy4yMTg3NSBDMjAuODE1NjAyOCwxNS44NzUgMjIuMTU3NDQ2OCwxNC4xNDA2MjUgMjMsMTIuMDE1NjI1IEMyMi4xMjYyNDExLDkuNzk2ODc1IDIwLjY5MDc4MDEsNy45OTIxODc1IDE4LjY5MzYxNyw2LjYwMTU2MjUgQzE2LjY5NjQ1MzksNS4yMTA5Mzc1IDE0LjQ2NTI0ODIsNC41MTU2MjUgMTIsNC41MTU2MjUgQzEwLjM3NzMwNSw0LjUxNTYyNSA4LjgxNzAyMTI4LDQuODQzNzUgNy4zMTkxNDg5NCw1LjUgTDcuMzE5MTQ4OTQsNS41IEw4Ljg2MzgyOTc5LDcgQzkuODkzNjE3MDIsNi42ODc1IDEwLjkzOTAwNzEsNi41MzEyNSAxMiw2LjUzMTI1IEMxMy44NzIzNDA0LDYuNTMxMjUgMTUuNjA0MjU1Myw3LjAyMzQzNzUgMTcuMTk1NzQ0Nyw4LjAwNzgxMjUgQzE4Ljc4NzIzNCw4Ljk5MjE4NzUgMTkuOTg4NjUyNSwxMC4zMjgxMjUgMjAuOCwxMi4wMTU2MjUgQzIwLjA1MTA2MzgsMTMuNTQ2ODc1IDE4Ljk3NDQ2ODEsMTQuNzk2ODc1IDE3LjU3MDIxMjgsMTUuNzY1NjI1IEwxNy41NzAyMTI4LDE1Ljc2NTYyNSBMMTguOTc0NDY4MSwxNy4yMTg3NSBaIE0xMiwxNy41IEMxMC4xMjc2NTk2LDE3LjUgOC4zOTU3NDQ2OCwxNy4wMDc4MTI1IDYuODA0MjU1MzIsMTYuMDIzNDM3NSBDNS4yMTI3NjU5NiwxNS4wMzkwNjI1IDQuMDExMzQ3NTIsMTMuNzAzMTI1IDMuMiwxMi4wMTU2MjUgQzMuNzkyOTA3OCwxMC43OTY4NzUgNC41ODg2NTI0OCw5Ljc1IDUuNTg3MjM0MDQsOC44NzUgTDUuNTg3MjM0MDQsOC44NzUgTDkuMDA0MjU1MzIsMTIuMjk2ODc1IEM5LjA2NjY2NjY3LDEzLjAxNTYyNSA5LjM1NTMxOTE1LDEzLjYzMjgxMjUgOS44NzAyMTI3NywxNC4xNDg0Mzc1IEMxMC4zODUxMDY0LDE0LjY2NDA2MjUgMTEuMDAxNDE4NCwxNC45NTMxMjUgMTEuNzE5MTQ4OSwxNS4wMTU2MjUgTDExLjcxOTE0ODksMTUuMDE1NjI1IEwxNC4wMTI3NjYsMTcuMzEyNSBDMTMuMzg4NjUyNSwxNy40Mzc1IDEyLjcxNzczMDUsMTcuNSAxMiwxNy41IFogTTE0LjgwODUxMDYsMTMgQzE0LjkzMzMzMzMsMTIuNjg3NSAxNC45OTU3NDQ3LDEyLjM1OTM3NSAxNC45OTU3NDQ3LDEyLjAxNTYyNSBDMTQuOTk1NzQ0NywxMS4xNzE4NzUgMTQuNzA3MDkyMiwxMC40NjA5Mzc1IDE0LjEyOTc4NzIsOS44ODI4MTI1IEMxMy41NTI0ODIzLDkuMzA0Njg3NSAxMi44NDI1NTMyLDkuMDE1NjI1IDEyLDkuMDE1NjI1IEMxMS42NTY3Mzc2LDkuMDE1NjI1IDExLjMyOTA3OCw5LjA3ODEyNSAxMS4wMTcwMjEzLDkuMjAzMTI1IEwxMS4wMTcwMjEzLDkuMjAzMTI1IEwxNC44MDg1MTA2LDEzIFoiIGlkPSLzsJuRIj48L3BhdGg+CiAgICAgICAgPC9nPgogICAgPC9nPgo8L3N2Zz4K)}.base__icon__svg.icon__play{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzY1NTdfODExNjMpIj4KPHBhdGggZD0iTTIxIDEyQzIxIDE2Ljk3MDYgMTYuOTcwNiAyMSAxMiAyMUM3LjAyOTQ0IDIxIDMgMTYuOTcwNiAzIDEyQzMgNy4wMjk0NCA3LjAyOTQ0IDMgMTIgM0MxNi45NzA2IDMgMjEgNy4wMjk0NCAyMSAxMloiIGZpbGw9IiMxRjIxMjQiLz4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xMCA4LjQ5NTFDMTAgOC4wOTY0MSAxMC40NDQgNy44NjE4IDEwLjc2OSA4LjA4ODczTDE1Ljc4ODkgMTEuNTkzNkMxNi4wNzA0IDExLjc5MDIgMTYuMDcwNCAxMi4yMDk4IDE1Ljc4ODkgMTIuNDA2NEwxMC43NjkgMTUuOTExM0MxMC40NDQgMTYuMTM4MiAxMCAxNS45MDM2IDEwIDE1LjUwNDlWOC40OTUxWiIgZmlsbD0id2hpdGUiLz4KPC9nPgo8ZGVmcz4KPGNsaXBQYXRoIGlkPSJjbGlwMF82NTU3XzgxMTYzIj4KPHJlY3Qgd2lkdGg9IjE4IiBoZWlnaHQ9IjE4IiBmaWxsPSJ3aGl0ZSIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoMyAzKSIvPgo8L2NsaXBQYXRoPgo8L2RlZnM+Cjwvc3ZnPgo=)}.base__icon__svg.icon__fig{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xMyA3LjQzODAyQzEyLjMyMDUgNy40MzgwMiAxMS42Njg5IDcuNzA3OTQgMTEuMTg4NCA4LjE4ODRDMTAuNzA3OSA4LjY2ODg3IDEwLjQzOCA5LjMyMDUyIDEwLjQzOCAxMEMxMC40MzggMTAuNjc5NSAxMC43MDc5IDExLjMzMTEgMTEuMTg4NCAxMS44MTE2QzExLjY2ODkgMTIuMjkyMSAxMi4zMjA1IDEyLjU2MiAxMyAxMi41NjJDMTMuNjc5NSAxMi41NjIgMTQuMzMxMSAxMi4yOTIxIDE0LjgxMTYgMTEuODExNkMxNS4yOTIxIDExLjMzMTEgMTUuNTYyIDEwLjY3OTUgMTUuNTYyIDEwQzE1LjU2MiA5LjMyMDUyIDE1LjI5MjEgOC42Njg4NyAxNC44MTE2IDguMTg4NEMxNC4zMzExIDcuNzA3OTQgMTMuNjc5NSA3LjQzODAyIDEzIDcuNDM4MDJaTTEwLjM3MDMgNy4zNzAyNkMxMS4wNjc3IDYuNjcyODEgMTIuMDEzNyA2LjI4MDk5IDEzIDYuMjgwOTlDMTMuOTg2MyA2LjI4MDk5IDE0LjkzMjMgNi42NzI4MSAxNS42Mjk3IDcuMzcwMjZDMTYuMzI3MiA4LjA2NzcxIDE2LjcxOSA5LjAxMzY2IDE2LjcxOSAxMEMxNi43MTkgMTAuOTg2MyAxNi4zMjcyIDExLjkzMjMgMTUuNjI5NyAxMi42Mjk3QzE0LjkzMjMgMTMuMzI3MiAxMy45ODYzIDEzLjcxOSAxMyAxMy43MTlDMTIuMDEzNyAxMy43MTkgMTEuMDY3NyAxMy4zMjcyIDEwLjM3MDMgMTIuNjI5N0M5LjY3MjgxIDExLjkzMjMgOS4yODA5OSAxMC45ODYzIDkuMjgwOTkgMTBDOS4yODA5OSA5LjAxMzY2IDkuNjcyODEgOC4wNjc3MSAxMC4zNzAzIDcuMzcwMjZaIiBmaWxsPSJ3aGl0ZSIvPgo8cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGNsaXAtcnVsZT0iZXZlbm9kZCIgZD0iTTYuNzE5MDEgMTMuNzE5QzYuMDM5NTMgMTMuNzE5IDUuMzg3ODggMTMuOTg4OSA0LjkwNzQxIDE0LjQ2OTRDNC40MjY5NSAxNC45NDk5IDQuMTU3MDIgMTUuNjAxNSA0LjE1NzAyIDE2LjI4MUM0LjE1NzAyIDE2Ljk2MDUgNC40MjY5NSAxNy42MTIxIDQuOTA3NDEgMTguMDkyNkM1LjM4Nzg4IDE4LjU3MzEgNi4wMzk1MyAxOC44NDMgNi43MTkwMSAxOC44NDNDNy4zOTg0OSAxOC44NDMgOC4wNTAxNCAxOC41NzMxIDguNTMwNiAxOC4wOTI2QzkuMDExMDcgMTcuNjEyMSA5LjI4MDk5IDE2Ljk2MDUgOS4yODA5OSAxNi4yODFWMTMuNzE5SDYuNzE5MDFaTTQuMDg5MjcgMTMuNjUxM0M0Ljc4NjcyIDEyLjk1MzggNS43MzI2NyAxMi41NjIgNi43MTkwMSAxMi41NjJIMTAuNDM4VjE2LjI4MUMxMC40MzggMTcuMjY3MyAxMC4wNDYyIDE4LjIxMzMgOS4zNDg3NCAxOC45MTA3QzguNjUxMjkgMTkuNjA4MiA3LjcwNTM1IDIwIDYuNzE5MDEgMjBDNS43MzI2NyAyMCA0Ljc4NjcyIDE5LjYwODIgNC4wODkyNyAxOC45MTA3QzMuMzkxODIgMTguMjEzMyAzIDE3LjI2NzMgMyAxNi4yODFDMyAxNS4yOTQ2IDMuMzkxODIgMTQuMzQ4NyA0LjA4OTI3IDEzLjY1MTNaIiBmaWxsPSJ3aGl0ZSIvPgo8cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGNsaXAtcnVsZT0iZXZlbm9kZCIgZD0iTTkuMjgwOTkgMEgxM0MxMy45ODYzIDAgMTQuOTMyMyAwLjM5MTgyMyAxNS42Mjk3IDEuMDg5MjdDMTYuMzI3MiAxLjc4NjcyIDE2LjcxOSAyLjczMjY3IDE2LjcxOSAzLjcxOTAxQzE2LjcxOSA0LjcwNTM1IDE2LjMyNzIgNS42NTEyOSAxNS42Mjk3IDYuMzQ4NzRDMTQuOTMyMyA3LjA0NjE5IDEzLjk4NjMgNy40MzgwMiAxMyA3LjQzODAySDkuMjgwOTlWMFpNMTAuNDM4IDEuMTU3MDJWNi4yODA5OUgxM0MxMy42Nzk1IDYuMjgwOTkgMTQuMzMxMSA2LjAxMTA3IDE0LjgxMTYgNS41MzA2QzE1LjI5MjEgNS4wNTAxNCAxNS41NjIgNC4zOTg0OSAxNS41NjIgMy43MTkwMUMxNS41NjIgMy4wMzk1MyAxNS4yOTIxIDIuMzg3ODggMTQuODExNiAxLjkwNzQxQzE0LjMzMTEgMS40MjY5NSAxMy42Nzk1IDEuMTU3MDIgMTMgMS4xNTcwMkgxMC40MzhaIiBmaWxsPSJ3aGl0ZSIvPgo8cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGNsaXAtcnVsZT0iZXZlbm9kZCIgZD0iTTQuMDg5MjcgMS4wODkyN0M0Ljc4NjcyIDAuMzkxODIzIDUuNzMyNjcgMCA2LjcxOTAxIDBIMTAuNDM4VjcuNDM4MDJINi43MTkwMUM1LjczMjY3IDcuNDM4MDIgNC43ODY3MiA3LjA0NjE5IDQuMDg5MjcgNi4zNDg3NEMzLjM5MTgyIDUuNjUxMjkgMyA0LjcwNTM1IDMgMy43MTkwMUMzIDIuNzMyNjcgMy4zOTE4MiAxLjc4NjcyIDQuMDg5MjcgMS4wODkyN1pNNi43MTkwMSAxLjE1NzAyQzYuMDM5NTMgMS4xNTcwMiA1LjM4Nzg4IDEuNDI2OTUgNC45MDc0MSAxLjkwNzQxQzQuNDI2OTUgMi4zODc4OCA0LjE1NzAyIDMuMDM5NTMgNC4xNTcwMiAzLjcxOTAxQzQuMTU3MDIgNC4zOTg0OSA0LjQyNjk1IDUuMDUwMTQgNC45MDc0MSA1LjUzMDZDNS4zODc4OCA2LjAxMTA3IDYuMDM5NTMgNi4yODA5OSA2LjcxOTAxIDYuMjgwOTlIOS4yODA5OVYxLjE1NzAySDYuNzE5MDFaIiBmaWxsPSJ3aGl0ZSIvPgo8cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGNsaXAtcnVsZT0iZXZlbm9kZCIgZD0iTTQuMDg5MjcgNy4zNzAyNkM0Ljc4NjcyIDYuNjcyODEgNS43MzI2NyA2LjI4MDk5IDYuNzE5MDEgNi4yODA5OUgxMC40MzhWMTMuNzE5SDYuNzE5MDFDNS43MzI2NyAxMy43MTkgNC43ODY3MiAxMy4zMjcyIDQuMDg5MjcgMTIuNjI5N0MzLjM5MTgyIDExLjkzMjMgMyAxMC45ODYzIDMgMTBDMyA5LjAxMzY2IDMuMzkxODIgOC4wNjc3MSA0LjA4OTI3IDcuMzcwMjZaTTYuNzE5MDEgNy40MzgwMkM2LjAzOTUzIDcuNDM4MDIgNS4zODc4OCA3LjcwNzk0IDQuOTA3NDEgOC4xODg0QzQuNDI2OTUgOC42Njg4NyA0LjE1NzAyIDkuMzIwNTIgNC4xNTcwMiAxMEM0LjE1NzAyIDEwLjY3OTUgNC40MjY5NSAxMS4zMzExIDQuOTA3NDEgMTEuODExNkM1LjM4Nzg4IDEyLjI5MjEgNi4wMzk1MyAxMi41NjIgNi43MTkwMSAxMi41NjJIOS4yODA5OVY3LjQzODAySDYuNzE5MDFaIiBmaWxsPSJ3aGl0ZSIvPgo8L3N2Zz4K)}.base__icon__svg.icon__pause{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGcgY2xpcC1wYXRoPSJ1cmwoI2NsaXAwXzYwNjJfMjE4KSI+CjxwYXRoIGQ9Ik0xOCAxMEMxOCAxNC40MTgzIDE0LjQxODMgMTggMTAgMThDNS41ODE3MiAxOCAyIDE0LjQxODMgMiAxMEMyIDUuNTgxNzIgNS41ODE3MiAyIDEwIDJDMTQuNDE4MyAyIDE4IDUuNTgxNzIgMTggMTBaIiBmaWxsPSIjMUYyMTI0Ii8+CjxwYXRoIGZpbGwtcnVsZT0iZXZlbm9kZCIgY2xpcC1ydWxlPSJldmVub2RkIiBkPSJNMTIuNjY2NyAxMy4yQzEyLjk2MTMgMTMuMiAxMy4yIDEyLjk5NTQgMTMuMiAxMi43NDI5VjcuMjU3MTlDMTMuMiA3LjAwNDcyIDEyLjk2MTMgNi44MDAwNSAxMi42NjY3IDYuODAwMDVIMTEuNkMxMS4zMDU1IDYuODAwMDUgMTEuMDY2NyA3LjAwNDcyIDExLjA2NjcgNy4yNTcxOVYxMi43NDI5QzExLjA2NjcgMTIuOTk1NCAxMS4zMDU1IDEzLjIgMTEuNiAxMy4ySDEyLjY2NjdaTTguNDAwMDUgMTMuMkM4LjY5NDYgMTMuMiA4LjkzMzM4IDEyLjk5NTQgOC45MzMzOCAxMi43NDI5VjcuMjU3MTlDOC45MzMzOCA3LjAwNDcyIDguNjk0NiA2LjgwMDA1IDguNDAwMDUgNi44MDAwNUg3LjMzMzM4QzcuMDM4ODMgNi44MDAwNSA2LjgwMDA1IDcuMDA0NzIgNi44MDAwNSA3LjI1NzE5VjEyLjc0MjlDNi44MDAwNSAxMi45OTU0IDcuMDM4ODMgMTMuMiA3LjMzMzM4IDEzLjJIOC40MDAwNVoiIGZpbGw9IndoaXRlIi8+CjwvZz4KPGRlZnM+CjxjbGlwUGF0aCBpZD0iY2xpcDBfNjA2Ml8yMTgiPgo8cmVjdCB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIGZpbGw9IndoaXRlIiB0cmFuc2Zvcm09InRyYW5zbGF0ZSgyIDIpIi8+CjwvY2xpcFBhdGg+CjwvZGVmcz4KPC9zdmc+Cg==)}@media (max-width: 480px){.base__icon__svg.xs-w-16{width:16px;height:16px}.base__icon__svg.xs-mr-1{margin-right:4px}.base__icon__svg.xs-hidden{display:none}.base__icon__svg.xs-inline{display:inline}}@media (max-width: 1024px){.base__icon__svg.lg-hidden{display:none}.base__icon__svg.lg-inline{display:inline}}.base__icon__svg.icon__hamburger{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTMuNzUgNi43NUgyMC4yNU0zLjc1IDEySDIwLjI1TTMuNzUgMTcuMjVIMjAuMjUiIHN0cm9rZT0iIzE2MTcyMCIgc3Ryb2tlLXdpZHRoPSIxLjUiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8L3N2Zz4K)}.base__icon__svg{background-repeat:no-repeat;background-size:cover;width:16px;height:16px;margin-right:8px;display:inline-block}.base__icon__svg.icon-close{background-image:url(data:image/svg+xml;base64,Cjxzdmcgd2lkdGg9JzIwJyBoZWlnaHQ9JzIwJyB2aWV3Qm94PScwIDAgMjAgMjAnIGZpbGw9J25vbmUnIHhtbG5zPSdodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2Zyc+PHBhdGggZD0nTTIgMThMMTggMk0yIDJMMTggMTgnIHN0cm9rZT0nIzE2MTcyMCcgc3Ryb2tlLXdpZHRoPSczJyBzdHJva2UtbGluZWNhcD0ncm91bmQnIHN0cm9rZS1saW5lam9pbj0ncm91bmQnLz48L3N2Zz4K)}.base__icon__svg.icon__close{background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxNiAxNiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIuNjY2MDIgMTMuMzMzMkwxMy4zMzI3IDIuNjY2NU0yLjY2NjAyIDIuNjY2NUwxMy4zMzI3IDEzLjMzMzIiIHN0cm9rZT0iIzlDQTVCMiIgc3Ryb2tlLXdpZHRoPSIxLjUiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8L3N2Zz4K)}.icon-loading-ripple{width:34px}#loading-spinner{display:none}#loading-spinner.active{display:block!important}#loading-spinner .loading_global img.icon-loading-ripple{width:64px}.primary-paragraph{font-size:12px;line-height:18px}.third-title{font-size:16px;line-height:24px}@media (min-width: 1024px){.primary-paragraph{font-size:16px;line-height:24px}.third-title{font-size:20px;line-height:30px}}.new-home-search.hidden{display:none}#bottom-sheet{position:fixed;inset:0;z-index:10000;visibility:hidden;opacity:0;transform:translateY(100%);transition:opacity .3s ease-in-out,visibility .3s ease-in-out,transform .3s ease-in-out}#bottom-sheet.show{visibility:visible;opacity:1;transform:translateY(0)}#bottom-sheet-backdrop{position:fixed;inset:0;opacity:0;visibility:hidden;background-color:#1f2124;z-index:9999}#bottom-sheet-backdrop.show{opacity:.5;visibility:visible}.template-tab-wrapper{--template-tab-padding--x: 12px;width:100%;display:flex;flex-direction:column;row-gap:.5rem;display:grid;grid-template-columns:1fr;box-sizing:border-box;padding:13px var(--template-tab-padding--x);grid-template-rows:32px auto 1fr!important;background:#fff;height:100%;overflow:hidden;border-right:1px solid var(--t-neutral-300)}.template-tab-top{display:flex;flex-direction:row;justify-content:space-between;align-items:center;margin-bottom:.25rem;height:30px}.template-tab-top p{font-size:12px;color:var(--t-neutral-900);font-weight:600}.template-tab-top button{width:24px;height:24px;padding:2px;font-size:0px}.template-tab-header{display:flex;align-items:center;justify-content:space-between;flex-direction:column;padding:8px 0}.template-tab-header.generate{display:grid;grid-template-rows:36px 26px auto 1fr;align-items:unset}.template-tab-header_search{width:100%;height:40px;box-sizing:border-box;position:relative}.template-tab-header_search input{background:#fff;width:100%;height:100%;border:1.5px solid rgb(222,225,229);border-radius:100px;font-size:12px;font-weight:500;line-height:18px;padding:8px 12px 8px 40px;box-sizing:border-box;color:var(--t-neutral-600)}.template-tab-header_search input::placeholder{color:var(--t-neutral-600)}@media (hover: hover){.template-tab-header_search input:hover{border-color:var(--t-primary-500)}}.template-tab-header_search input:focus{border-color:var(--t-primary-500)}.template-tab-header_search>svg{position:absolute;left:12px;top:8px;width:20px;height:20px}.template-tab-header_tags{overflow:hidden;width:calc(var(--t-w-sidebar) - 2 * var(--template-tab-padding--x));position:relative}.template-tab-header .search-box-template_dropdown{z-index:999;top:42px;left:0;width:100%;background-color:#fff;box-shadow:0 1px 3px #00000014;border-radius:10px;margin:0;overflow-y:auto;position:absolute;height:0;transition:opacity .2s ease-in,filter .2s ease-in}.template-tab-header .search-box-template_dropdown.show{height:200px}.template-tab-header .search-box-template_dropdown-content{padding:8px}.template-tab-header .search-box-template_dropdown ul li.no-result{font-size:12px;font-weight:400;padding:20px 0;display:flex;gap:5px;flex-direction:column;align-items:center}.template-tab-header .search-box-template_dropdown ul li *{font-size:13px}.template-tab-header .search-box-template_dropdown ul li>a{color:#000;width:100%;display:flex;gap:10px;padding:10px 9px;font-size:13px;border-radius:4px}.template-tab-header .search-box-template_dropdown ul li>a em{font-weight:600;font-style:inherit}.template-tab-header .search-box-template_dropdown ul li>a:hover{background:#0000000d}.template-tab-header .search-box-template_dropdown #search-box--loading{display:none}.template-tab-header .search-box-template_dropdown #search-box--loading.active{display:block}.template-tab-header .search-box-template_dropdown #search-box--loading .skeleton1{display:flex;height:36px;justify-content:center;align-items:center;padding:9px}.template-tab-header .search-box-template_dropdown #search-box--loading .skeleton1 .content{width:100%;height:100%}.template-tab-body{width:100%;height:100%;margin:0 auto;overflow-y:auto;display:grid;grid-template-columns:1fr;grid-template-rows:auto 36px 1fr}.template-tab-body::-webkit-scrollbar{display:none}.template-tab-body_title p{font-size:12px;font-weight:600;line-height:20px;color:#161720;text-align:left;margin-bottom:8px;margin-top:8px}.template-tab-body_list{display:grid;grid-template-columns:repeat(2,minmax(0px,1fr));column-gap:12px;height:100%;padding:0 2px 30px;align-content:start}.template-tab-body_list #generate-template-hydrate{grid-column:span 2}.template-tab-body_list .product{margin-bottom:12px}.template-tab-body_list .product .label-tags{position:absolute;left:6px;top:6px}.template-tab-body_list .product .label-tags p{width:fit-content;height:18px;padding:2px 8px;border-radius:50px;border:1px solid rgb(233,238,243);display:flex;align-items:center;justify-content:center;z-index:10;background-color:#fff}.template-tab-body_item{position:relative;max-width:inherit;display:flex;flex-direction:column;gap:6px;margin-bottom:12px;border-radius:10px;border:1px solid rgb(244,246,249);box-shadow:#1f21241f 0 2px 4px;overflow:hidden;transition:transform .3s ease-in-out;box-sizing:border-box}.template-tab-body_item_thumbnail{background:linear-gradient(90deg,#f2f2f2,#e7e7e7);height:100%;width:100%;border-radius:0;max-width:100%}.template-tab-body_item_title{padding:0 8px 6px}.template-tab-body_item_title p{font-size:10px;font-weight:600;line-height:14px;color:#1f2124;text-align:left;margin:0;-webkit-font-smoothing:antialiased;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.template-tab-body_item_label{position:absolute;left:6px;top:6px;width:fit-content;height:18px;padding:2px 8px;border-radius:50px;border:1px solid rgb(233,238,243);display:flex;align-items:center;justify-content:center;z-index:10;background-color:#fff}.template-tab-body_item_label p{font-size:10px;font-weight:500;line-height:14px;text-align:left;margin:0;-webkit-font-smoothing:antialiased}.template-tab-body-csr{overflow-y:auto;grid-template-rows:auto 36px 1fr}.template-tab-body-csr::-webkit-scrollbar{display:none}.list-tags{display:flex;max-width:100%;flex-wrap:nowrap;overflow-x:auto}.list-tags::-webkit-scrollbar{display:none}.list-tags:after{content:"";position:absolute;z-index:1;top:0;bottom:0;right:0;width:16px;background:linear-gradient(90deg,#fff0,#fff);display:block}.list-tags .tag-item{text-transform:capitalize;width:fit-content;display:flex;height:26px;border-radius:100px;border:1px solid rgb(222,225,229);padding:0 8px;margin-right:8px;align-items:center;white-space:nowrap;cursor:pointer;transition:.3s ease-in-out;font-size:12px;font-weight:500;line-height:18px;color:inherit;text-align:left;-webkit-font-smoothing:antialiased;box-sizing:border-box}.list-tags .tag-item.active{background-color:#1e5ae11a;border-color:var(--t-neutral-300)}.list-tags .tag-item.active>a{color:var(--t-primary-500)}.list-tags .tag-item>a{color:#000}.search-pin{position:absolute;right:8px;top:50%;transform:translateY(-50%);display:flex;flex-direction:row;gap:4px;padding-left:12px;padding-right:6px;background:#f5f7fa;border-radius:100px;border:1px solid rgb(222,225,229);align-items:center;height:24px;transition:.3s ease-in-out;max-width:100px;justify-content:space-between;z-index:10}.search-pin-name{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:12px;font-weight:500;color:#1f2124;text-align:left;margin:0;-webkit-font-smoothing:antialiased}.search-pin-close{background:#1f2124;width:14px;height:14px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;color:#fff}.search-pin.--hide{display:none}.template-tab-empty{margin-top:100px;display:flex;flex-direction:column;gap:24px;align-items:center}.template-tab-empty p{font-size:12px;font-weight:400;color:#828994;text-align:left;margin:0;-webkit-font-smoothing:antialiased}@media screen and (min-width: 1600px){.template-tab-header_tags,.template-tab-body{width:calc(var(--t-w-sidebar) - 24px)}}@media screen and (max-width: 1024px){.template-tab-header_tags{width:calc(100vw - 24px)}}@keyframes spinner{0%{opacity:1}50%{opacity:.5}to{opacity:1}}.loading-container{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.loading-container .item{box-shadow:0 1px 4px #00000029;display:flex;flex-direction:column;border-radius:6px;overflow:hidden}.loading-container .item .image{min-height:100px}.loading-container .item .title{padding:10px}.loading-container .item .title span{height:17px;display:block}.loading-image-skeleton{width:100%;height:150px;background-color:#e7e7e7!important;top:0;position:relative;overflow:hidden}.loading-image-skeleton:after{position:absolute;inset:0;transform:translate(-100%);background-image:linear-gradient(90deg,#fff0 0,#fff3 20%,#ffffff80 60%,#fff0)!important;animation:shimmer 2s infinite;content:""}@media (hover: hover){.list-tags .tag-item:hover{background-color:#1e5ae11a;border-color:var(--t-neutral-300)}}.loading-image{top:0;position:relative;overflow:hidden}.loading-image:after{position:absolute;inset:0;background:linear-gradient(90deg,#f2f2f2,#e7e7e7);animation:shimmer 2s linear infinite;content:""}.skeleton{background:linear-gradient(90deg,#f2f2f2,#e7e7e7);animation:shimmer 2s linear infinite}.top-mobile{display:flex;justify-content:space-between;padding:0 16px;align-items:center;border-bottom:1px solid #e1e4e8}.top-mobile-text{font-family:Inter,Arial;font-size:13px;font-weight:600;color:inherit;text-align:left;margin:0;-webkit-font-smoothing:antialiased}#loading-skeleton{display:grid;width:100vw;height:100vh;grid-template-areas:"nav header" "nav content";grid-template-columns:300px minmax(0,1fr);grid-template-rows:56px minmax(0,1fr)}.template-tab-wrapper{overflow-x:hidden}.template-tab-wrapper.loading{pointer-events:none;opacity:.7}.skeleton-sidebar{background:#fbfcfe;grid-area:nav;width:100%;border-right:1px solid #dee1e5;display:grid;grid-template-rows:56px 56px 1fr;grid-template-columns:minmax(0,1fr)}.skeleton-sidebar[active-tab=dashboard] #left-filter-section,.skeleton-sidebar[active-tab=dashboard] #generate-tab{display:none!important}.skeleton-sidebar[active-tab=dashboard] #dashboard-hydrate{display:flex}.skeleton-sidebar[active-tab=dashboard] .top>ul>li[data-source=dashboard]{opacity:1;color:#1e0dff}.skeleton-sidebar[active-tab=dashboard] .top>ul>li[data-source=dashboard] svg{background-color:#1e5ae11a;color:#1e0dff;border:1px solid #1e0dff}.skeleton-sidebar[active-tab=dashboard] .top>ul>li[data-source=dashboard]:after{opacity:1}.skeleton-sidebar[active-tab=left-filter-section] #dashboard-hydrate,.skeleton-sidebar[active-tab=left-filter-section] #generate-tab{display:none!important}.skeleton-sidebar[active-tab=left-filter-section] #left-filter-section{display:grid!important}.skeleton-sidebar[active-tab=left-filter-section] .top>ul>li[data-source=left-filter-section]{opacity:1;color:#1e0dff}.skeleton-sidebar[active-tab=left-filter-section] .top>ul>li[data-source=left-filter-section] svg{background-color:#1e5ae11a;color:#1e0dff;border:1px solid #1e0dff}.skeleton-sidebar[active-tab=left-filter-section] .top>ul>li[data-source=left-filter-section]:after{opacity:1}.skeleton-sidebar[active-tab=generate-tab] #left-filter-section,.skeleton-sidebar[active-tab=generate-tab] #dashboard-hydrate{display:none!important}.skeleton-sidebar[active-tab=generate-tab] #generate-tab{display:flex;overflow-y:hidden;height:100%}.skeleton-sidebar[active-tab=generate-tab] .top>ul>li[data-source=generate-tab]{opacity:1;color:#1e0dff}.skeleton-sidebar[active-tab=generate-tab] .top>ul>li[data-source=generate-tab] svg{background-color:#1e5ae11a;color:#1e0dff;border:1px solid #1e0dff}.skeleton-sidebar[active-tab=generate-tab] .top>ul>li[data-source=generate-tab]:after{opacity:1}.skeleton-content{grid-area:content}.skeleton-content--toolbar{width:100%;height:48px;border-bottom:1px solid #dee1e5;padding:10px 1rem;display:flex;flex-direction:row;align-items:center}.skeleton-content--toolbar_left{border-right:1px solid #dee1e5;display:flex;flex-direction:row;gap:6px;padding-right:1rem;align-items:center}.skeleton-content--body{width:100%;height:100%;background:#f8f9fa;position:relative;padding-top:40px}.skeleton-content--body_left{position:absolute;left:24px;top:24px;width:56px;height:300px;background-color:#fff;display:flex;padding:12px;flex-direction:column;align-items:center;gap:1.25rem;border:1px solid #f4f6f9;border-radius:6px;border:1px solid #dee1e5}.skeleton-content--body_middle{background-color:#fff;max-width:800px;height:100%;margin:0 auto;box-shadow:0 2px 4px #1f21241f;border:1px solid #f4f6f9}.skeleton-content--body_middle .content{max-width:620px;padding-top:64px;margin:0 auto;display:flex;flex-direction:column;gap:8px}.skeleton-content--body_middle .content .skeleton-element{height:8px}.skeleton-content--body_middle .content .skeleton-element:nth-child(1){width:100%}.skeleton-content--body_middle .content .skeleton-element:nth-child(2){width:75%}.skeleton-content--body_middle .content .skeleton-element:nth-child(3){width:80%}.skeleton-content--body_right{position:absolute;right:0;top:0;bottom:0;width:74px;padding-top:12px;background-color:#fff;border-left:1px solid #dee1e5;display:flex;flex-direction:column;gap:1.25rem;align-items:center}.skeleton-icon-circle{width:18px;height:18px;border-radius:100px}.skeleton-icon-square{width:24px;height:24px;border-radius:2px}.skeleton-element{min-width:56px;border-radius:100px;height:24px}.skeleton-element.small{height:18px}#dashboard-hydrate-skeleton{width:100%;height:100%;display:flex;flex-direction:column;padding:16px 12px;gap:8px}#dashboard-hydrate-skeleton .item{padding:8px 6px;width:100%;min-height:36px;display:flex;gap:6px}#dashboard-hydrate-skeleton .item .icon{width:18px;height:18px;border-radius:100px}#dashboard-hydrate-skeleton .item .content{width:100%;height:100%;border-radius:10px}#dashboard-hydrate-skeleton .item.sub-item{padding-left:36px}#tab-skeleton{height:56px;display:flex;padding:16px 12px;border-bottom:1px solid #e1e4e8}#tab-skeleton .tab-item{padding:14px 10px;flex:1;display:flex;justify-content:center;align-items:center;gap:4px}#tab-skeleton .tab-item .tab-icon{border-radius:100px;width:16px;height:16px}#tab-skeleton .tab-item .tab-content{border-radius:10px;width:100%;height:16px}.top ul{margin:0;padding:0px 1rem;list-style:none;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #e1e4e8;height:56px}.top ul li,.top ul a{flex:1 1 0%;font-size:12px;font-weight:500;line-height:18px;text-align:center;color:#1f2124;position:relative;cursor:pointer;border-bottom:2px solid transparent;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;height:56px;padding-top:6px}.top ul li>svg,.top ul a>svg{color:#1e0dff;width:26px;height:26px;color:#1f2124;padding:2px;border-radius:6px;border:1px solid transparent}.top ul li.active a,.top ul a.active a{color:#1e0dff}.top ul li.active svg,.top ul a.active svg{background-color:#1e5ae11a;color:#1e0dff;border:1px solid #1e0dff}.top ul li:after{opacity:0;background-color:#1e0dff;width:100%;height:2px;content:"";position:absolute;bottom:-2px;left:0;transition:.3s opacity ease-in}.top ul a{opacity:1;padding:0 10px}#loading-skeleton{grid-template-columns:minmax(0,1fr)}.generate-tab-wrapper>form{height:100%}.generate-tab-wrapper .generator-content{position:fixed;width:100%;height:100%;left:0;padding:20px 14px 10px;background-color:#fff;top:34px;border-radius:16px 16px 0 0}@media (min-width: 1024px){.skeleton-sidebar{grid-template-rows:56px 1fr}.top-mobile{display:none}#loading-skeleton{width:100%;grid-template-columns:0px minmax(0,1fr)}.generate-tab-wrapper .backdrop{display:none!important}.generate-tab-wrapper .generator-content{position:relative;border:unset;border-radius:unset;top:unset;padding:unset;background-color:unset}.generate-tab-wrapper .generator-content .generator-content-bottom>button{height:unset}}@media screen and (max-width: 1024px){#dashboard-header-ssr,#dashboard-editor-ssr{display:none}}@media screen and (min-width: 1600px){#loading-skeleton{width:100%;grid-template-columns:0px minmax(0,1fr)}}.skeleton-header{padding-left:0;padding-right:0}.skeleton-header--logo{padding-left:1rem!important;display:flex;flex-direction:row;align-items:center;gap:0}.skeleton-header--logo a{text-size-adjust:100%;font-family:Inter,sans-serif;-webkit-user-select:none;user-select:none;margin:0;padding:0;border:0;vertical-align:baseline;box-sizing:border-box;padding-left:.5rem!important;padding-right:.5rem!important;font-weight:600!important;font-size:.875rem!important;color:#1e0dff;text-decoration:none}.skeleton-ssr_doc.skeleton-ssr.header-wrapper{width:100%;display:grid;grid-template-columns:auto 25% 1fr;grid-template-rows:1fr;gap:0px;border-bottom:1px solid #e1e4e8;align-items:center}.skeleton-ssr_doc.skeleton-ssr.center-block{display:flex;flex-direction:row;gap:10px;align-items:center;min-width:30%}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal{display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;background:#fff;height:55px}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .right-group{display:flex;align-items:center}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled{display:flex;flex-direction:row;gap:6px;padding:0 10px;align-items:center}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled #doc--fixed-comment-button{display:inline-flex}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .CommentBlockStyled{display:flex;gap:4px;height:32px;box-sizing:content-box}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .fixed-comment-list-button{border:1px solid rgb(31,33,36);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;position:relative}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-block{position:relative;display:flex;align-items:center}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-child{width:32px;height:32px;display:flex;justify-content:center;align-items:center}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-download-button-block{position:relative}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-download-button-child{border:1px solid rgb(31,33,36);padding:6px 15px;border-radius:100px;background:#fff;height:18px;box-sizing:content-box;display:flex;justify-content:center;align-items:center;gap:8px;order:unset;font-family:Inter,Arial,sans-serif;font-size:13px;font-style:normal;font-weight:600;line-height:20px;cursor:pointer}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-block{display:inline-flex;order:unset}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-child{position:relative;display:flex;pointer-events:auto}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button{height:32px;padding:6px 16px;border:none;justify-content:center;align-items:center;gap:8px;border-radius:100px;display:flex;cursor:pointer;background-color:#1e0dff;color:#fff}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group{margin-left:auto!important;margin-right:auto!important}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block{position:relative;white-space:nowrap}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button{font-weight:600;font-size:14px;line-height:20px;border-top:none;border-right:none;border-left:none;border-image:initial;border-bottom:none;background-color:transparent;color:#cfd6dd;padding:.375rem 1rem}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button.active{color:#1f2124}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block:after{content:" ";position:absolute;left:0;width:66px;transform:translate(0);transition:transform .15s,width .1s;will-change:transform,width;background:#1f2124;height:2px;bottom:-12px;white-space:nowrap}.skeleton-ssr_doc.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button span{display:inline-flex;width:auto;height:1.125rem;border-radius:1rem;color:#fff;font-weight:600;font-size:10px;line-height:1;background-color:var(--t-neutral-900);align-items:center;justify-content:center;margin-left:10px;padding:.25rem .5rem}@media screen and (min-width: 1600px){.skeleton-ssr_doc.skeleton-ssr.center-block{min-width:35%}.skeleton-ssr_doc.skeleton-ssr.header-wrapper{grid-template-columns:auto 30% 1fr}}.skeleton-ssr_form.skeleton-ssr.header-wrapper{width:100%;display:grid;grid-template-columns:auto 25% 1fr;grid-template-rows:1fr;gap:0px;border-bottom:1px solid #e1e4e8;align-items:center}.skeleton-ssr_form.skeleton-ssr.center-block{display:flex;flex-direction:row;gap:10px;align-items:center;min-width:30%}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal{display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;background:#fff;height:55px;padding:.5rem 1rem}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .right-group{display:flex;align-items:center}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled{display:flex;flex-direction:row;gap:.5rem;align-items:center}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled #doc--fixed-comment-button{display:inline-flex}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .CommentBlockStyled{display:flex;gap:4px;height:32px;box-sizing:content-box}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .fixed-comment-list-button{border:1px solid rgb(31,33,36);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;position:relative}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-block{position:relative;display:flex;align-items:center}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-child{width:32px;height:32px;display:flex;justify-content:center;align-items:center}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-preview-button-block{position:relative}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-preview-button-child{border:1px solid rgb(31,33,36);padding:4px 16px;border-radius:100px;background:#fff;box-sizing:content-box;display:flex;justify-content:center;align-items:center;gap:.25rem;order:unset;font-family:Inter,Arial,sans-serif;font-size:.875rem;font-style:normal;font-weight:400;line-height:22px;cursor:pointer}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-block{display:inline-flex;order:unset}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-preview-button-form-block{border-radius:50rem;border:1px solid #1f2124;padding:.375rem;width:32px;height:32px}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-child{position:relative;display:flex;pointer-events:auto}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button{height:32px;padding:6px 16px;border:none;justify-content:center;gap:8px;border-radius:100px;display:flex;color:#fff;font-family:Inter,Arial;font-size:14px;font-weight:400;line-height:20px;text-size-adjust:100%;background:#0000;outline:none;box-sizing:border-box;border:1px solid transparent;padding:var(--t-btn-padding-y) var(--t-btn-padding-x);font-size:.875rem;font-family:inherit;line-height:1.375rem;display:inline-flex;white-space:nowrap;gap:.25rem;align-items:center;-webkit-user-select:none;user-select:none;text-transform:none;appearance:button;justify-content:start;border-radius:50rem;background-color:#1e0dff;cursor:pointer;padding-left:1rem;padding-right:1rem}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group{margin-left:auto!important;margin-right:auto!important}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block{position:relative;white-space:nowrap}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button{font-weight:600;font-size:14px;line-height:20px;border-top:none;border-right:none;border-left:none;border-image:initial;border-bottom:none;background-color:transparent;color:#cfd6dd;padding:.375rem 1rem}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button.active{color:#1f2124}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block:after{content:" ";position:absolute;left:0;width:66px;transform:translate(0);transition:transform .15s,width .1s;will-change:transform,width;background:#1f2124;height:2px;bottom:-12px;white-space:nowrap}.skeleton-ssr_form.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button span{display:inline-flex;width:auto;height:1.125rem;border-radius:1rem;color:#fff;font-weight:600;font-size:10px;line-height:1;background-color:var(--t-neutral-900);align-items:center;justify-content:center;margin-left:10px;padding:.25rem .5rem}@media screen and (min-width: 1600px){.skeleton-ssr_form.skeleton-ssr.center-block{min-width:35%}.skeleton-ssr_form.skeleton-ssr.header-wrapper{grid-template-columns:auto 30% 1fr}}.skeleton-ssr_graphic.skeleton-ssr.header-wrapper{width:100%;display:grid;grid-template-columns:auto 25% 1fr;grid-template-rows:1fr;gap:0px;border-bottom:1px solid #e1e4e8;align-items:center}.skeleton-ssr_graphic.skeleton-ssr.center-block{display:flex;flex-direction:row;gap:10px;align-items:center;min-width:30%}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal{display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;background:#fff;height:55px}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .right-group{display:flex;align-items:center}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled{display:flex;flex-direction:row;gap:8px;padding:0 10px;align-items:center}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled #doc--fixed-comment-button{display:inline-flex}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .CommentBlockStyled{display:flex;gap:4px;height:32px;box-sizing:content-box}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .fixed-comment-list-button{border:1px solid rgb(31,33,36);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;position:relative}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-block{position:relative;display:flex;align-items:center}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-child{cursor:pointer;-webkit-user-select:none;user-select:none;display:flex;align-items:center;border:1px solid transparent;min-height:24px;min-width:24px;padding:8px;border-radius:6px;opacity:1;pointer-events:auto;color:#dee1e5}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-download-button-block{position:relative}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-download-button-child{border:1px solid rgb(31,33,36);padding:6px 16px;border-radius:100px;background:#fff;height:18px;box-sizing:content-box;display:flex;justify-content:center;align-items:center;gap:8px;order:unset;font-family:Inter,Arial,sans-serif;font-size:13px;font-style:normal;font-weight:600;line-height:20px;cursor:pointer}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-block{display:inline-flex;order:unset}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-child{position:relative;display:flex;pointer-events:auto}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button{height:32px;padding:6px 16px;border:none;justify-content:center;align-items:center;gap:8px;border-radius:100px;display:flex;cursor:pointer;background-color:#1e0dff;color:#fff}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button p{font-family:Inter,Arial;font-size:14px;font-weight:600;line-height:20px;color:inherit;text-align:left;margin:0}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group{margin-left:auto!important;margin-right:auto!important}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block{position:relative;white-space:nowrap}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button{font-weight:600;font-size:14px;line-height:20px;border-top:none;border-right:none;border-left:none;border-image:initial;background-color:transparent;color:#cfd6dd;padding:.375rem 1rem}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button.active{color:#1f2124}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block:after{content:" ";position:absolute;left:0;width:66px;transform:translate(0);transition:transform .15s,width .1s;will-change:transform,width;background:#1f2124;height:2px;bottom:-12px;white-space:nowrap}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button span{display:inline-flex;width:auto;height:1.125rem;border-radius:1rem;color:#fff;font-weight:600;font-size:10px;line-height:1;background-color:var(--t-neutral-900);align-items:center;justify-content:center;margin-left:10px;padding:.25rem .5rem}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-zoom-fit-block{cursor:pointer;-webkit-user-select:none;user-select:none;display:flex;align-items:center;border:1px solid transparent;min-height:24px;min-width:24px;padding:8px;border-radius:6px;opacity:1;pointer-events:auto;color:#dee1e5}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-placeholder-div{height:100%;width:auto;border-left:1px solid rgb(222,225,229)}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-zoom-fit-button{display:flex;align-items:center;gap:4px}.skeleton-ssr_graphic.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-zoom-fit-label{font-family:Inter,sans-serif;color:#1f2124;font-size:12px;line-height:18px;font-weight:600}@media screen and (min-width: 1600px){.skeleton-ssr_graphic.skeleton-ssr.center-block{min-width:35%}.skeleton-ssr_graphic.skeleton-ssr.header-wrapper{grid-template-columns:auto 30% 1fr}}.skeleton-share-button-text{font-family:Inter,Arial;font-size:14px;font-weight:600;line-height:20px;color:inherit;text-align:left;margin:0;-webkit-font-smoothing:antialiased}.skeleton-header .center-block{margin-left:22px;box-sizing:border-box}.skeleton-header .center-block p{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:250px;padding:4px 8px;font-weight:600;font-size:14px;font-family:inherit;color:#000;line-height:20px;-webkit-font-smoothing:antialiased}.skeleton-ssr_whiteboard.skeleton-ssr.header-wrapper{width:100%;display:grid;grid-template-columns:auto 25% 1fr;grid-template-rows:1fr;gap:0px;border-bottom:1px solid #e1e4e8;align-items:center}.skeleton-ssr_whiteboard.skeleton-ssr.center-block{display:flex;flex-direction:row;gap:10px;align-items:center;min-width:30%}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal{display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;background:#fff;height:55px}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .right-group{display:flex;align-items:center}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled{display:flex;flex-direction:row;padding:0 10px;align-items:center}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled #doc--fixed-comment-button{display:inline-flex}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .CommentBlockStyled{display:flex;gap:4px;height:32px;box-sizing:content-box}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .fixed-comment-list-button{border:1px solid rgb(31,33,36);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;position:relative}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-block{position:relative;display:flex;align-items:center;padding-top:3px}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-three-dots-child{padding:.5rem .75rem;display:inline-flex}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-download-button-block{position:relative;margin-left:.5rem;margin-right:.5rem}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-download-button-child{border:1px solid rgb(31,33,36);padding:6px 16px;border-radius:100px;background:#fff;height:18px;box-sizing:content-box;display:flex;justify-content:center;align-items:center;gap:8px;order:unset;font-family:Inter,Arial,sans-serif;font-size:13px;font-style:normal;font-weight:600;line-height:20px;cursor:pointer}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-block{display:inline-flex;order:unset}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button-child{position:relative;display:flex;pointer-events:auto}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button{height:32px;padding:6px 16px;border:none;justify-content:center;align-items:center;gap:8px;border-radius:100px;display:flex;cursor:pointer;background-color:#1e0dff;color:#fff}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-share-button p{font-family:Inter,Arial;font-size:14px;font-weight:600;line-height:20px;color:inherit;text-align:left;margin:0}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group{margin-left:auto!important;margin-right:auto!important}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block{position:relative;white-space:nowrap}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button{font-weight:600;font-size:14px;line-height:20px;border-top:none;border-right:none;border-left:none;border-image:initial;background-color:transparent;color:#cfd6dd;padding:.375rem 1rem}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button.active{color:#1f2124}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block:after{content:" ";position:absolute;left:0;width:66px;transform:translate(0);transition:transform .15s,width .1s;will-change:transform,width;background:#1f2124;height:2px;bottom:-12px;white-space:nowrap}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-form__tab-group .ssr-form__tab-block button span{display:inline-flex;width:auto;height:1.125rem;border-radius:1rem;color:#fff;font-weight:600;font-size:10px;line-height:1;background-color:var(--t-neutral-900);align-items:center;justify-content:center;margin-left:10px;padding:.25rem .5rem}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-zoom-fit-block{cursor:pointer;-webkit-user-select:none;user-select:none;display:flex;align-items:center;min-height:24px;min-width:24px;border-radius:6px;opacity:1;pointer-events:auto;color:#dee1e5;padding:.125rem .5rem}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-placeholder-div{height:100%;width:auto;border-left:1px solid rgb(222,225,229)}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-zoom-fit-button{display:flex;align-items:center;margin-right:-1px}.skeleton-ssr_whiteboard.skeleton-ssr.top-toolbar-portal .ssr-DownloadSaveSectionStyled .skeleton-zoom-fit-label{font-family:Inter,sans-serif;color:#1f2124;font-size:12px;line-height:18px;font-weight:600;margin-right:.5rem}@media screen and (min-width: 1600px){.skeleton-ssr_whiteboard.skeleton-ssr.center-block{min-width:35%}.skeleton-ssr_whiteboard.skeleton-ssr.header-wrapper{grid-template-columns:auto 30% 1fr}}#loading-skeleton{-webkit-font-smoothing:antialiased}#loading-skeleton .loading-container{display:flex;flex-direction:column;flex:1;background:#f8f9fa}#loading-skeleton .loading-container .gradient-bg{background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton .loading-container .white-bg{background-color:#fff}#loading-skeleton .loading-container .gray-bg{background-color:#f8f9fa}#loading-skeleton .loading-container .border-bottom{border-bottom:1px solid #cfd6dd}#loading-skeleton .loading-container .border-top{border-top:1px solid #cfd6dd}#loading-skeleton .loading-container .wrapper{display:flex;flex-direction:column;width:100%;height:100%;background-color:transparent;margin-top:24px}#loading-skeleton .loading-container .primary-header{height:56px;background-color:#fff;align-items:center;padding:0 16px;gap:8px;display:grid;grid-template-columns:auto 1fr 250px auto}#loading-skeleton .loading-container .home-section{flex:1;display:flex;align-items:center;gap:8px;max-width:106px}#loading-skeleton .loading-container .home-section button{font-size:0}#loading-skeleton .loading-container .home-section button img{width:18px;height:18px}#loading-skeleton .loading-container .home-section a{color:var(--t-primary-500);font-weight:600;font-size:.875rem}#loading-skeleton .loading-container .search-section{display:flex;align-items:center;height:40px;flex-grow:4;border-radius:100px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton .loading-container .name-section{flex:0 0 250px;padding:0 36px 0 16px}#loading-skeleton .loading-container .input-section{padding-left:34px;height:20px;font-weight:500;font-size:12px;font-family:inherit;color:#000;line-height:20px;outline:none;width:calc(31ch + 1rem);max-width:250px;min-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}#loading-skeleton .loading-container .buttons-section-container{flex:1;display:flex;flex-direction:row-reverse}#loading-skeleton .loading-container .buttons-section{display:flex;align-items:center;gap:8px;padding:0 10px}#loading-skeleton .loading-container .buttons-section--share{height:32px;padding:0 16px;display:flex;justify-content:center;align-items:center;gap:8px;border-radius:100px;background:#1e0dff;color:#fff;font-size:12px;line-height:20px;font-weight:500;cursor:pointer}#loading-skeleton .loading-container .buttons-section--share img{filter:brightness(0) saturate(100%) invert(100%) sepia(8%) saturate(7500%) hue-rotate(245deg) brightness(114%) contrast(106%)}#loading-skeleton .loading-container .buttons-section--download{height:32px;padding:0 16px;display:flex;justify-content:center;align-items:center;gap:8px;border-radius:100px;border:1px solid rgb(31,33,36);background-color:#fff;color:#1f2124;font-size:12px;line-height:20px;font-weight:500;cursor:pointer}#loading-skeleton .loading-container .buttons-section--circle{cursor:pointer;-webkit-user-select:none;user-select:none;display:flex;align-items:center;border:1px solid rgb(31,33,36);min-height:24px;min-width:24px;border-radius:99em;opacity:1;pointer-events:auto;color:transparent;width:32px;height:32px;justify-content:center}#loading-skeleton .loading-container .secondary-header{height:34px;width:100%;display:flex;align-items:center;background-color:#f8f9fa;padding-left:16px}#loading-skeleton .loading-container .primary-container{background-color:#f8f9fa;display:flex;flex:1;justify-content:center}#loading-skeleton .loading-container .main-container{flex:1;display:flex;align-items:center;justify-content:center}#loading-skeleton .loading-container .square-18,#loading-skeleton .loading-container .square-24{border-radius:2px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton .loading-container .square-18{width:18px;height:18px}#loading-skeleton .loading-container .square-24{width:24px;height:24px}#loading-skeleton .loading-container .rectangle-43{flex:1;max-width:43px;height:20px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton .loading-container .rectangle-48{width:48px;height:10px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton .loading-container .circle-32,#loading-skeleton .loading-container .circle-69,#loading-skeleton .loading-container .circle-119{background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7);border-radius:100px}#loading-skeleton .loading-container .circle-32{width:32px;height:32px}#loading-skeleton .loading-container .circle-69{width:69px;height:32px}#loading-skeleton .loading-container .circle-119{width:119px;height:32px}#loading-skeleton .loading-container .breadcrumb-placeholder{height:18px;width:100%;max-width:467px;border-radius:2px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton .loading-container .toolbox{width:80px;padding:4px;display:flex;flex-direction:column;align-items:center;gap:4px}#loading-skeleton .loading-container .toolbox-item{display:flex;gap:2px;flex-direction:column;width:100%;align-items:center;justify-content:center;padding:4px}#loading-skeleton .loading-container .wrapper{width:300px;height:6px;position:relative}#loading-skeleton .loading-container .progress-bar{width:100%;height:100%;background:linear-gradient(90deg,#1e0dff,#c0bbff);border-radius:3px;position:absolute;top:0;animation:animate-progress-bar 5s ease-out}#loading-skeleton .loading-container .progress-bar-shadow{width:100%;height:100%;background:#e9eef3;border-radius:12px}#loading-skeleton .loading-container .logo-icon-header{width:32px;height:32px}#loading-skeleton .tag-container{display:flex;gap:4px}#loading-skeleton .sidebar-header{padding:13px 12px;display:flex;justify-content:space-between;align-items:center}#loading-skeleton .sidebar-header .placeholder{height:20px;width:171px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7);border-radius:4px}#loading-skeleton .search-placeholder{width:100%;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7);border-radius:100px;height:32px;margin-bottom:12px}#loading-skeleton .tag-placeholder{display:flex;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7);height:18px;flex:1;flex-basis:137px;border-radius:100px}#loading-skeleton .sidebar-content-group{padding-top:8px;padding-left:12px;padding-right:12px}#loading-skeleton .card-wrapper{display:flex;gap:12px;flex:1;flex-wrap:wrap}#loading-skeleton .main-title{max-width:100%;width:171px;height:20px;border-radius:4px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7);margin-top:16px}#loading-skeleton .card-placeholder{display:flex;flex-direction:column;gap:4px;width:100%;flex-basis:124px;flex-grow:1;margin-top:12px}#loading-skeleton .card-placeholder .content{display:flex;height:139px;flex-basis:124px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7);border-radius:4px 4px 0 0}#loading-skeleton .card-placeholder .sub-title{width:100%;height:10px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7);border-radius:2px}#loading-skeleton-mobile{display:none;flex-direction:column;width:100vw;height:100vh;background-color:transparent}#loading-skeleton-mobile .primary-header{height:56px;background-color:#fff;display:flex;align-items:center;padding:0 16px;gap:8px}#loading-skeleton-mobile .home-section{flex:1;display:flex;align-items:center;gap:8px;max-width:121px}#loading-skeleton-mobile .home-section button{font-size:0}#loading-skeleton-mobile .home-section button img{width:18px;height:18px}#loading-skeleton-mobile .input-section{height:20px;display:flex;align-items:center;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton-mobile .buttons-section{flex:1;display:flex;align-items:center;gap:8px}#loading-skeleton-mobile .primary-container{background-color:#f8f9fa;display:flex;flex:1;position:relative;padding-left:48px;padding-right:48px;align-items:center;justify-content:center;flex-direction:column}#loading-skeleton-mobile .main-container{flex:1;display:flex;align-items:center;justify-content:center}#loading-skeleton-mobile .gradient-bg{background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton-mobile .square{border-radius:2px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton-mobile .square.round{border-radius:100px}#loading-skeleton-mobile .square.xs{width:18px;height:18px}#loading-skeleton-mobile .square.md{width:24px;height:24px}#loading-skeleton-mobile .square.lg{width:32px;height:32px}#loading-skeleton-mobile .rectangle-48{width:48px;height:10px;background:linear-gradient(90deg,#e7e7e7 -100.19%,#f2f2f2,#e7e7e7)}#loading-skeleton-mobile .v-divider{width:1px;height:24px;background:#f7f9fa}#loading-skeleton-mobile .expand{display:flex;flex:1}#loading-skeleton-mobile .toolbox-item{display:flex;gap:2px;flex-direction:column;width:100%;align-items:center;justify-content:center}#loading-skeleton-mobile .fixed-bottom-bar{display:flex;padding-left:16px;background-color:#fff;border-top:1px solid #cfd6dd;height:56px;justify-content:center}#loading-skeleton-mobile .wrapper{width:100%;height:6px;position:relative;margin-top:16px}#loading-skeleton-mobile .progress-bar{width:100%;height:100%;background:linear-gradient(90deg,#1e0dff,#c0bbff);border-radius:3px;position:absolute;top:0;animation:animate-progress-bar 10s ease-out}#loading-skeleton-mobile .progress-bar-shadow{width:100%;height:100%;background:#e9eef3;border-radius:12px}@keyframes animate-progress-bar{0%{width:0}9%{width:60%}to{width:100%}}#loading-skeleton-mobile .buttons-section--circle{cursor:pointer;-webkit-user-select:none;user-select:none;display:flex;align-items:center;border:1px solid rgb(31,33,36);min-height:24px;min-width:24px;border-radius:99em;opacity:1;pointer-events:auto;color:transparent;width:32px;height:32px;justify-content:center}#loading-skeleton-mobile .buttons-section--share{background-color:var(--t-primary-500);border-color:var(--t-primary-500)}#loading-skeleton-mobile .buttons-section--share img{filter:brightness(0) saturate(100%) invert(99%) sepia(0%) saturate(7437%) hue-rotate(242deg) brightness(140%) contrast(100%)}#loading-skeleton-ssr[data-editor-type=graphic] .buttons-section--copy,#loading-skeleton-ssr[data-editor-type=graphic] .buttons-section--preview,#loading-skeleton-ssr[data-editor-type=whiteboard] .buttons-section--copy,#loading-skeleton-ssr[data-editor-type=whiteboard] .buttons-section--preview,#loading-skeleton-ssr[data-editor-type=document] .buttons-section--size,#loading-skeleton-ssr[data-editor-type=document] .buttons-section--preview,#loading-skeleton-ssr[data-editor-type=document] .buttons-section--copy{display:none}#loading-skeleton-ssr[data-editor-type=form]{grid-template-columns:auto 1fr 1fr}#loading-skeleton-ssr[data-editor-type=form] .loading-container .primary-header{grid-template-columns:auto 1fr 1fr auto}#loading-skeleton-ssr[data-editor-type=form] .loading-container .primary-header .name-section{display:flex;justify-content:flex-end}#loading-skeleton-ssr[data-editor-type=form] .buttons-section--copy,#loading-skeleton-ssr[data-editor-type=form] .buttons-section--size,#loading-skeleton-ssr[data-editor-type=form] .buttons-section--comment{display:none}@media screen and (max-width: 1024px){#loading-skeleton{display:none}#loading-skeleton-mobile{display:flex}}.product{width:100%;position:relative}.product .label-tags{flex:0;height:0px;max-height:0px;z-index:1;position:absolute;top:10px;left:10px}.product .label-tags p{font-size:14px;font-weight:600;line-height:22px;display:inline-block;padding:0 10px;color:#161720;border-radius:100px;background:#fff;border:1px solid #828994;text-transform:capitalize}.product .starred-icon-wrapper{position:absolute;top:10px;right:5px;z-index:1;background-color:#fff;width:32px;height:32px;display:flex;justify-content:center;align-items:center;border-radius:999px}.product .starred-icon-wrapper .starred{display:none}.product .starred-icon-wrapper[data-is-starred=true]{background-color:unset}.product .starred-icon-wrapper[data-is-starred=true] .starred{display:unset}.product .starred-icon-wrapper[data-is-starred=true] .un-starred{display:none}.product .starred-icon-wrapper:hover{cursor:pointer}.product .starred-icon-wrapper:hover .starred{display:unset!important}.product .starred-icon-wrapper:hover .un-starred{display:none!important}.product .pro-tags{z-index:1;position:absolute;top:10px;left:10px;height:1.5rem}.product>a{display:flex;flex-direction:column;gap:8px;position:relative}.product>a>p{order:1;font-size:12px;font-style:normal;font-weight:500;line-height:150%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#1f2124}.product>a>img{order:0}.product>a.rotate-shadow{overflow:unset;display:flex;position:relative}.product>a.rotate-shadow:after{content:"";position:absolute;width:100%;height:60%;background-color:#ebebeb;transform:rotate(-3deg);top:0}.product>a.rotate-shadow:before{content:"";position:absolute;width:100%;height:70%;background-color:#eee;transform:rotate(2deg)}.product>a.rotate-shadow img{z-index:1;position:relative}@media (min-width: 1024px){.product>a.rotate-shadow:after,.product>a.rotate-shadow:before{height:89%}}.product>a>img,.product>a>video{width:100%;height:auto;object-fit:cover;object-position:center;border:1px solid #cfd6dd;border-radius:8px}.product>a>img.lazy{opacity:0}.product .card-image{position:relative;width:100%;border-radius:10px;border:1px solid #f2f3f4;height:259px;overflow:hidden;display:flex;flex-direction:column}.product .card-image.video .icon__play,.product .card-image.video .icon__pause{z-index:1;position:absolute;width:50px;height:50px;top:50%;left:50%;transform:translate(-50%,-50%);cursor:pointer}.product .card-image.video.play .icon__pause{display:block}.product .card-image.video.play .icon__play,.product .card-image .icon__pause{display:none}@media (min-width: 1024px){.product .card-image:hover.video .icon__play{display:none}}.product .card-image.rotate-shadow{overflow:unset;display:flex;position:relative}.product .card-image.rotate-shadow:after{content:"";position:absolute;width:100%;height:100%;background-color:#ebebeb;transform:rotate(-3deg);top:0}.product .card-image.rotate-shadow:before{content:"";position:absolute;width:100%;height:100%;background-color:#eee;transform:rotate(2deg)}.product .card-image.rotate-shadow img{z-index:1;position:relative}.product .card-label{font-size:13px;font-weight:600;line-height:16px;margin-top:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.product .card-label span,.product .card-label p{color:#1f2124}.product .card-label p{text-overflow:ellipsis;overflow:hidden}.chat-box{position:relative;height:auto;display:flex;flex-direction:column}.chat-box.unset-height{height:unset}.chat-box .btn.expand-btn,.chat-box .btn.collapse-btn{position:absolute;top:8px;right:8px;z-index:1;border:none;padding:4px;height:auto;background-color:transparent;border-radius:999px}@media (hover: hover){.chat-box .btn.expand-btn:hover,.chat-box .btn.collapse-btn:hover{background-color:#1e5ae11a}}.chat-box .prompt-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:8px}.chat-box .prompt-actions .prompt-actions-left{display:flex;flex:1;gap:8px;scrollbar-width:none}.chat-box .prompt-actions .prompt-actions-right{display:flex;gap:8px;padding-left:8px}.chat-box .upload-btn{height:32px}@media screen and (max-width: 1024px){.chat-box .prompt-actions .upload-btn,.chat-box .prompt-actions .brand-btn{width:32px;padding:8px;border-radius:999px}.chat-box .prompt-actions .upload-btn span,.chat-box .prompt-actions .brand-btn span{display:none}}.chat-box .editors-bar-container{width:100%;position:relative;margin-top:.5rem}.chat-box .editors-bar-container .editors-bar{display:flex;gap:8px;overflow-x:auto}.chat-box .editors-bar-container .editors-bar::-webkit-scrollbar{width:0;height:0;-ms-overflow-style:none;scrollbar-width:none;display:none}.chat-box .prompt-card{border:1px solid #1e0dff;padding:12px;border-radius:14px;background:#fff;display:flex;flex-direction:column;transition:border-color .3s ease-in-out}@media (hover: hover){.chat-box .prompt-card:hover:not(:focus-within){border-color:#a79eff}}.chat-box .prompt-card:focus-within{border-color:#1e0dff}.chat-box .prompt-card .upload-files-container{height:0;transition:height .3s ease-in-out}.chat-box .prompt-card .upload-files-container.has-files{height:94px}.chat-box .chat-input{max-height:500px;padding:0 8px 0 0;color:#2b293f;border:0px solid rgb(152,164,174);font-size:12px;resize:none;font-weight:500;border:none;overflow:auto;outline:none;box-shadow:none;background:#fff;transition:height .3s ease-in-out;height:2rem;min-height:2rem!important;margin-bottom:1rem}.chat-box .chat-input.refresh{transform:scale(1)}.chat-box .chat-input::placeholder{font-weight:600}.chat-box .chat-input::-webkit-scrollbar{width:4px;height:4px}.chat-box .chat-input::-webkit-scrollbar-thumb{background-color:#cfd6dd;border-radius:4px}.chat-box .internet-search{border-radius:100px;display:flex;align-items:center;font-size:12px;line-height:18px;flex-shrink:0;gap:4px;font-weight:500}.chat-box .internet-search.border{border:1px solid var(--t-neutral-300);height:32px;width:32px;align-items:center;justify-content:center}.chat-box .internet-search.active{color:var(--t-primary-500)}.chat-box .custom-switch{border-color:#0000001a;background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%23CFD6DD'/></svg>")}.chat-box .custom-switch:focus{box-shadow:none}.chat-box .custom-switch:hover{cursor:pointer}.chat-box .custom-switch:hover:not(:disabled):not(.disabled):not(:checked){box-shadow:none;border-color:#0000001a;background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%23CFD6DD'/></svg>");background-color:#1e5ae11a}.chat-box .tooltip-trigger:hover:not(:disabled){background-color:transparent}.chat-box .tooltip-content{width:250px}.chat-box .tooltip-content.tooltip-content{white-space:normal;padding:8px;border-radius:8px}.chat-box .tooltip-content .view-plan{text-align:center;text-decoration:underline;margin-top:8px;font-weight:500;font-size:12px}.chat-box .description-wrapper{display:flex;flex-wrap:wrap;flex-direction:column;gap:4px;width:100%}.chat-box #btn-pricing{width:100%;color:var(--t-primary-500);padding:6px 16px}.chat-box .content-box{border:1px solid var(--t-neutral-300);border-radius:8px;padding:1rem;display:flex;flex-direction:column;gap:4px}.chat-box .content-box.mt-16{margin-top:16px}.chat-box .description-item{font-size:12px;line-height:1.5;font-weight:400;display:flex;gap:4px}.chat-box .description-item.fw-600{font-weight:600}.chat-box .description-item.heading{gap:8px;font-weight:600;font-size:14px;align-items:center;margin-bottom:4px}.chat-box .description-item.align-center{text-align:center}.chat-box .description-item.underline{text-decoration:underline}.chat-box .offcanvas-content{padding:16px;display:flex;flex-direction:column}.chat-box .offcanvas-content .end{align-items:end;position:absolute;right:8px;top:8px}.chat-box .offcanvas-content .end svg{width:24px;height:24px}.chat-box .offcanvas-content .offcanvas-heading{font-size:16px;line-height:1.5;text-align:center;justify-content:center;margin-top:8px;margin-bottom:16px}.chat-box .offcanvas-content #btn-pricing.primary{color:var(--t-neutral-0);background-color:var(--t-primary-500);width:100%;margin-top:16px}.chat-box .btn:active{border-color:var(--Neutral-300, #cfd6dd)}#chat-box-container{background:transparent;width:100%}#chat-box-container .internet-search{display:flex;align-items:center;font-size:12px;line-height:18px;flex-shrink:0;gap:4px;font-weight:500;border:0px;border-radius:100px;padding:6px}#chat-box-container .internet-search:hover{cursor:pointer}#chat-box-container .internet-search .search-text{color:var(--t-neutral-900)}@media (max-width: 767px){#chat-box-container .internet-search{border:1px solid var(--t-neutral-300)}#chat-box-container .internet-search.active{color:var(--t-primary-500);background-color:var(--t-primary-50)}}#chat-box-container .switch-input{width:3rem;height:1.5rem;margin:0;border-radius:1.5em;appearance:none;transition:all .3s ease-in-out;background-position:left center;background-image:url('data:image/svg+xml;utf8,<svg viewBox="-4 -4 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle r="3" fill="%23CFD6DD"/></svg>');background-color:#fff;background-repeat:no-repeat;background-size:contain;border:1px solid var(--t-neutral-300);flex-shrink:0}#chat-box-container .switch-input:hover:not(:disabled):not(.disabled):not(:checked){border:1px solid var(--t-neutral-300);background-color:var(--t-primary-50);cursor:pointer;background-image:url('data:image/svg+xml;utf8,<svg viewBox="-4 -4 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle r="3" fill="%23CFD6DD"/></svg>')}#chat-box-container .switch-input:checked{border-color:var(--t-neutral-300);background-color:var(--t-primary-50);background-position:right center;background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%231e0dff'/></svg>")}#chat-box-container .switch-input.disabled,#chat-box-container .switch-input:disabled{background-color:var(--t-neutral-100);background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%23CFD6DD'/></svg>")}#chat-box-container .switch-input.primary:hover:not(:disabled):not(.disabled):not(:checked){border-color:var(--t-primary-300);cursor:pointer;background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%237a6dff'/></svg>")}#chat-box-container .switch-input.primary:focus,#chat-box-container .switch-input.primary:focus-visible{border-color:var(--t-primary-300)}#chat-box-container .switch-input.primary:focus:not(:hover):not(:checked),#chat-box-container .switch-input.primary:focus-visible:not(:hover):not(:checked){background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%23a79eff'/></svg>")}#chat-box-container .switch-input.primary:checked{border-color:var(--t-primary-300);background-image:url("data:image/svg+xml;utf8,<svg viewBox='-4 -4 8 8' fill='none' xmlns='http://www.w3.org/2000/svg'><circle r='3' fill='%231E0DFF'/></svg>")}@media (max-width: 768px){#chat-box-container #chat-upload-btn-ssr p,#chat-box-container #chatUpload p{display:none}}#chat-box-container .editor-btn{white-space:nowrap}#chat-box-container .editor-btn.active{color:#1e0dff;border-color:#cfd6dd}@media (hover: hover){#chat-box-container .editor-btn:hover{background-color:#1e5ae11a}#chat-box-container .editor-btn:hover .chat-box-tag-icon,#chat-box-container .editor-btn:hover span{color:#000}}#chat-box-container .editor-btn .chat-box-tag-icon{color:var(--tag-icon-color)}#chat-box-container .btn.active{border-color:var(--Neutral-300, #cfd6dd)}.custom-tooltip{border-radius:8px;padding:8px}.web-search-term-wrapper{display:flex;flex-wrap:wrap;flex-direction:column;gap:4px;max-width:234px}.web-search-term-wrapper #btn-pricing{width:100%;color:var(--t-primary-500);padding:6px 16px}.web-search-term-wrapper .item{font-size:12px;line-height:1.5;font-weight:400;display:flex;gap:4px;white-space:normal;color:#fff}.web-search-term-wrapper .item.heading{gap:8px;font-weight:600;font-size:14px;align-items:center;margin-bottom:4px}.web-search-term-wrapper .item.fw-600{font-weight:600}@media (max-width: 768px){.web-search-term-wrapper .item{color:var(--t-neutral-900)}}@media (max-width: 768px){.web-search-term-wrapper{width:100%;gap:4px;border-radius:8px;padding:16px;border:1px solid var(--t-neutral-300);margin-top:16px;max-width:100%}}.brand-apply-wrapper body{padding-top:0}.brand-apply-wrapper .title{text-align:center;font-size:16px;font-weight:600}.brand-apply-wrapper .title svg{position:absolute;right:8px;top:8px}.brand-apply-wrapper .sub-title{text-align:center;font-size:12px;font-weight:500}.brand-apply-wrapper .sub-title button{text-decoration:underline}.pro-button{border-radius:100px;padding:6px 8px;background-color:#f2f5fd;color:var(--t-primary-500);border:1px solid var(--t-neutral-300);font-size:12px;font-weight:400;line-height:1.5;display:flex;gap:4px;align-items:center;justify-content:center;border:1px solid transparent;transition:background-color .3s ease-in-out,color .3s ease-in-out,border-color .3s ease-in-out}@media (max-width: 768px){.pro-button{background-color:var(--t-primary-500);color:var(--t-neutral-0)}}.pro-button:hover{cursor:pointer;border-color:#cfd6dd}.box-description{display:flex;flex-direction:column}.web-search-title{text-align:center;font-size:16px;font-weight:600}.web-search-title svg{position:absolute;right:8px;top:8px}.web-search-body{padding-top:0}::-webkit-scrollbar-thumb{background-color:#cfd6dd;border-radius:4px}::-webkit-scrollbar{width:4px;height:4px}.sidebar-wrapper{display:none}#navigation-template{top:0;z-index:2020;pointer-events:none;opacity:0}#navigation-template.active{opacity:1;pointer-events:unset}#navigation-template.active .template-tab-wrapper{bottom:0%;padding-bottom:0!important;margin:0!important}#navigation-template .template-tab-wrapper{bottom:-100%;transition:bottom .3s ease-in-out;opacity:1!important;height:80vh}.chat-section-wrapper{position:fixed;top:0;left:0;width:100vw;height:100dvh;padding-left:0;transition:padding-left .3s ease-in-out}.chat-page{height:100dvh;width:100%;display:flex;align-items:center;justify-content:center;position:relative}.chat-page .chat-container{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;position:absolute;inset:0;z-index:1;background-color:#fff;border-right:1px solid transparent;will-change:transform,width,border-color;transition:width .3s ease-in-out,border-color .3s ease-in-out,left .3s ease-in-out}.chat-page .chat-container.has-chat-content .welcome-section{padding:40px 12px 12px;bottom:0;transform:translateY(0)}.chat-page .chat-container .chat-history-section{flex:1;width:100%;max-width:100%;flex-direction:column;align-items:center;justify-content:flex-end;gap:12px;display:flex;height:0;transition:height .3s ease-in-out;padding:0}.chat-page .chat-container .chat-history-section .chat-history-containter{width:100%;display:flex;flex-direction:column;justify-content:flex-end;height:100%;position:relative}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list{overflow-y:scroll;max-height:100%;height:fit-content;scroll-behavior:smooth}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list::-webkit-scrollbar-thumb{background-color:transparent}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list.show-scrollbar::-webkit-scrollbar-thumb{background-color:#cfd6dd}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .chat-block-row{display:flex;align-items:flex-start;flex-direction:column;margin-bottom:32px;max-width:1024px}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .chat-user-bubble{display:flex;padding:12px;justify-content:center;align-items:center;gap:10px;border-radius:1.5em;background:#1e5ae11a;color:#1f2124;font-size:12px;font-style:normal;font-weight:500;line-height:150%;-webkit-user-select:text;user-select:text;white-space:pre-wrap}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .chat-result-row{display:flex;gap:18px}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .chat-result-row .tag-btn{background-color:#fff;height:32px}@media (hover: hover){.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .chat-result-row .tag-btn:hover{background-color:#1e5ae11a}}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .chat-result-row .suggestion-tags::-webkit-scrollbar{width:0;height:0}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .chat-result-card{width:140px;height:170px;background:#f5f7fc;border-radius:10px;border:1px solid #e4e7ec;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;opacity:0;transform:scale(0);transform-origin:0 0;animation:grow-in .3s ease forwards;animation-delay:var(--delay-animation, 0s)}.chat-page .chat-container .chat-history-section .chat-history-containter .chat-history-list .card-title{margin-top:10px;font-size:15px;color:#23243b;font-weight:500}.chat-page .chat-container .welcome-section{display:flex;flex-direction:column;align-items:center;justify-content:flex-start;gap:12px;width:100%;padding:40px 12px 12px;transition:bottom .3s ease-in-out,padding .3s ease-in-out;z-index:2}.chat-page .chat-container .welcome-section .suggestions-list{width:100%;margin:0 auto}.chat-page .chat-container .welcome-section .suggestion-btn{width:100%;border:none;background:transparent;text-align:left;padding:8px 0;font-size:14px;cursor:pointer;color:#222}.chat-page .chat-container .welcome-section .suggestion-btn:hover{background:#f5f6fa}.loading-container{display:flex;align-items:center;gap:8px;height:24px;flex-shrink:0}.loading-container .loading-label{font-size:12px;font-style:normal;font-weight:500;line-height:150%;background:linear-gradient(90deg,#1f2124,#9c9a9a 54.15%,#1f2124 98.86%);background-size:200% auto;background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:shine 1.5s linear infinite}#chat-loading{margin-bottom:40px}.chat-result-title{color:#1f2124;font-size:12px;font-style:normal;font-weight:500;line-height:150%}.ai-editor-container{height:100%;width:100%;visibility:hidden;opacity:0;transition:visibility .3s linear,opacity .3s linear;position:relative;padding-left:var(--t-w-sidebar)!important}.ai-editor-container *::-webkit-scrollbar{width:0;height:0}.main-content.show-editor .chat-container{width:var(--t-w-sidebar);border-color:#cfd6dd;left:0}.main-content.show-editor .chat-container .chat-history-section .chat-block-row{padding:0 12px}.main-content.show-editor .ai-editor-container{height:100%;visibility:visible;opacity:1;display:flex;flex-direction:column;align-items:center;gap:10px}.main-content.show-editor .back-btn-container{left:0;transform:translate(0);height:32px;padding:0 16px 8px;transition:left .3s ease-in-out,padding .3s ease-in-out}@media screen and (max-width: 1599px){.main-content.show-editor .prompt-actions .upload-btn,.main-content.show-editor .prompt-actions .brand-btn{width:32px;padding:8px;border-radius:999px}.main-content.show-editor .prompt-actions .upload-btn span,.main-content.show-editor .prompt-actions .brand-btn span{display:none}}.chat-box-containter{width:100%;max-width:1024px}.animation-fade-in-up{opacity:0;transform:translateY(40px);transition:opacity .3s ease-in-out,transform .3s ease-in-out;animation:fade-in-up .5s forwards}.animation-slide-left{opacity:0;transform:translate(20%);transition:opacity .3s ease-in-out,transform .3s ease-in-out;animation:slide-left .3s forwards}@keyframes scaleUpDown{0%{transform:scale(1)}50%{transform:scale(1.2)}to{transform:scale(1)}}@keyframes spinner{0%{transform:rotate(0)}to{transform:rotate(360deg)}}@keyframes shine{0%{background-position:200% center}to{background-position:0% center}}@keyframes grow-in{to{transform:scale(1);opacity:1}}@keyframes fade-in-up{to{opacity:1;transform:translateY(0)}}@keyframes slide-left{to{opacity:1;transform:translate(0)}}.group_search_with_filter{padding-left:0!important;transition:padding-right .3s ease-in-out}.card-content{display:flex;align-items:center;justify-content:center;flex-direction:column}.editor-btn{white-space:nowrap}.editor-btn.active{color:#1e0dff;border-color:#cfd6dd}@media (hover: hover){.editor-btn:hover{background-color:#1e5ae11a}.editor-btn:hover .chat-box-tag-icon,.editor-btn:hover span{color:#000}}.editor-btn .chat-box-tag-icon{color:var(--tag-icon-color)}.body-container.has-left-side-bar .main-content:not(.show-editor) .chat-section-wrapper{padding-left:var(--t-w-sidebar)}@media (max-width: 479px){.body-container.has-left-side-bar .main-content:not(.show-editor) .chat-section-wrapper{padding-left:0}}.body-container.has-left-side-bar .main-content:not(.show-editor) .group-header-btn{visibility:hidden;opacity:0}@media (max-width: 479px){.body-container.has-left-side-bar .main-content:not(.show-editor) .group-header-btn{left:0}}@media (max-width: 479px){.chat-page .chat-container .chat-history-section .chat-block-row{padding:0 12px}.chat-page .chat-container .welcome-section{padding:12px}.chat-page .chat-container .welcome-section .welcome{font-size:26px;line-height:39px}.chat-page .prompt-actions .upload-btn,.chat-page .prompt-actions .brand-btn{width:32px;padding:8px;border-radius:999px}.chat-page .prompt-actions .upload-btn span,.chat-page .prompt-actions .brand-btn span{display:none}.chat-page .chat-container{transition:unset;width:100%}.chat-page .ai-editor-container{flex:unset;position:fixed;inset:0;transition:transform .3s ease-in-out;transform:translate(100%);z-index:3;padding-left:0!important;opacity:1;visibility:visible}.main-content.show-editor .chat-container{width:100%}.main-content.show-editor .ai-editor-container{transform:translate(0)}}.show-menu-mobile-chat{display:flex;align-items:center;justify-content:center}.back-btn-container{width:1028px;max-width:100%;z-index:2;height:32px;display:flex;align-items:flex-end;background-color:#fff;padding:0 0 8px;transition:padding .3s ease-in-out}@media (max-width: 479px){.back-btn-container{display:none}}.back-btn-container .back-btn{display:flex;align-items:center;justify-content:center;gap:8px;padding:0 16px;height:32px;border-radius:999px;background-color:#e9eef3;transition:background-color .3s ease-in-out}.back-btn-container .back-btn .icon-wrapper{display:inline-block;width:16px;height:16px;background-color:#1f2124;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-size:contain;mask-size:contain;-webkit-mask-position:center;mask-position:center;mask-image:var(--icon-url);-webkit-mask-image:var(--icon-url);transition:background-color .3s ease-in-out}.back-btn-container .back-btn span{color:#1f2124;font-size:12px;font-style:normal;font-weight:500;line-height:150%;transition:color .3s ease-in-out}.back-btn-container .back-btn svg{color:#1f2124;transition:color .3s ease-in-out}@media (hover: hover){.back-btn-container .back-btn:hover:not(:focus){background-color:#1e5ae11a}.back-btn-container .back-btn:hover:not(:focus) .icon-wrapper{background-color:#1f2124}.back-btn-container .back-btn:hover:not(:focus) span,.back-btn-container .back-btn:hover:not(:focus) svg{color:#1f2124}}.back-btn-container .back-btn:focus .icon-wrapper{background-color:#1e0dff}.back-btn-container .back-btn:focus span,.back-btn-container .back-btn:focus svg{color:#1e0dff}.group-header-navigation-btn,.group-header-btn{width:100%;display:flex;flex-direction:row;justify-content:flex-start;align-items:center;gap:8px;background:transparent;z-index:2;flex-shrink:0;padding:16px 12px;visibility:visible;opacity:1;transition:visibility .3s ease-in-out,opacity .3s ease-in-out}@media (min-width: 1024px){.group-header-navigation-btn .btn-back-mobile,.group-header-btn .btn-back-mobile{display:none}}.group-header-navigation-btn .new-chat-btn,.group-header-btn .new-chat-btn{width:32px;height:32px;display:flex;align-items:center;justify-content:center;background-color:transparent;border:1px solid transparent;border-radius:999px;transition:background-color .3s ease-in-out,border-color .3s ease-in-out}@media (hover: hover){.group-header-navigation-btn .new-chat-btn:hover:not(:focus),.group-header-btn .new-chat-btn:hover:not(:focus){background-color:#1e5ae11a;border-color:#cfd6dd}}.group-header-navigation-btn .new-chat-btn:focus,.group-header-btn .new-chat-btn:focus{border-color:#cfd6dd;background-color:#1e5ae11a}.group-header-navigation-btn .new-chat-btn:focus .icon-wrapper,.group-header-btn .new-chat-btn:focus .icon-wrapper{background-color:#1e0dff}.group-header-navigation-btn .new-chat-btn:focus svg,.group-header-btn .new-chat-btn:focus svg{color:#1e0dff}.group-header-navigation-btn .new-chat-btn svg,.group-header-btn .new-chat-btn svg{color:#1f2124;transition:color .3s ease-in-out}.group-header-navigation-btn .new-chat-btn .icon-wrapper,.group-header-btn .new-chat-btn .icon-wrapper{display:inline-block;width:20px;height:20px;background-color:#1f2124;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-size:contain;mask-size:contain;-webkit-mask-position:center;mask-position:center;mask-image:var(--icon-url);-webkit-mask-image:var(--icon-url);transition:background-color .3s ease-in-out}.group-header-navigation-btn a,.group-header-btn a{display:flex;flex-direction:row;justify-content:center;align-items:center}.group-header-navigation-btn{min-height:unset;padding:0 8px 8px;margin-bottom:8px}.product{border-radius:8px;display:flex;transition:transform .3s ease-in-out;flex-direction:column}.product:hover{transform:translateY(-4px)}.product .label-tags p{font-size:10px;padding:0 8px}.product>a>p{font-size:12px}.product .card-image{border-radius:20px 20px 0 0;height:auto;border:none}.product .card-image.video,.product .card-image.loaded{height:auto}.product .card-image.loaded img{display:unset;height:auto;opacity:1}.product .card-image.loaded .loading{display:none}.product .card-image>img{border-top-left-radius:20px;border-top-right-radius:20px}.product .card-image .loading{position:absolute;width:100%;height:100%;background-color:#e7e7e7}.product .card-image .loading:after{position:absolute;inset:0;transform:translate(-100%);background-image:linear-gradient(90deg,#fff0 0,#fff3 20%,#ffffff80 60%,#fff0);animation:shimmer 2s infinite;content:""}.product .card-label{text-overflow:ellipsis;overflow:hidden;font-size:14px;line-height:14px;font-weight:600;padding:16px 12px;margin:unset;white-space:nowrap;text-align:center}.template-tab-body-csr .loading-container{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;height:auto}@keyframes shimmer{0%{opacity:1}50%{opacity:.5}to{opacity:1}}#single-popup .popup-overlay.close-icon-white .icon-close{background-repeat:no-repeat;background-size:cover;width:16px;height:16px;display:inline-block}.mega-menu-list .items-wrapper .column{margin-right:70px}.mega-menu-list .items-wrapper .column .column-list>li>a{display:block}@media (min-width: 1024px){.mega-menu-list{top:34px}.signedin #navigation-template{left:var(--t-w-sidebar-mini)}#navigation-template .template-tab-wrapper{height:100%}}#chat-user-bubble{width:100%;max-width:1024px}#chat-user-input{display:flex;justify-content:center;align-items:center;color:#1f2124;font-size:12px;font-style:normal;font-weight:500;line-height:150%;-webkit-user-select:text;user-select:text;padding:12px;gap:10px;border-radius:1.5em;background:#1e5ae11a;white-space:pre-wrap;float:right}

</style>
<style>
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXV0poK5.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXx0poK5.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXd0poK5.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXZ0poK5.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXh0pg.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WRhyzbi.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459W1hyzbi.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WZhyzbi.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wdhyzbi.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wlhyw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WRhyzbi.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459W1hyzbi.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WZhyzbi.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wdhyzbi.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wlhyw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAX-k2Qn.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAz-k2Qn.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAT-k2Qn.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAv-k2Qn.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuHT-k2Qn.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuGb-k2Qn.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAf-k2Qn.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAb-k2Qn.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAj-kw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3GUBGEe.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3iUBGEe.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3CUBGEe.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3-UBGEe.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMawCUBGEe.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMaxKUBGEe.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3OUBGEe.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3KUBGEe.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBA.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3GUBGEe.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3iUBGEe.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3CUBGEe.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3-UBGEe.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMawCUBGEe.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMaxKUBGEe.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3OUBGEe.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3KUBGEe.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBA.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

</style>
<style>
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXV0poK5.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXx0poK5.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXd0poK5.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXZ0poK5.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXh0pg.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WRhyzbi.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459W1hyzbi.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WZhyzbi.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wdhyzbi.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wlhyw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WRhyzbi.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459W1hyzbi.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WZhyzbi.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wdhyzbi.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wlhyw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAX-k2Qn.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAz-k2Qn.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAT-k2Qn.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAv-k2Qn.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuHT-k2Qn.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuGb-k2Qn.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAf-k2Qn.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAb-k2Qn.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAj-kw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3GUBGEe.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3iUBGEe.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3CUBGEe.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3-UBGEe.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMawCUBGEe.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMaxKUBGEe.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3OUBGEe.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3KUBGEe.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBA.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3GUBGEe.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3iUBGEe.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3CUBGEe.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3-UBGEe.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMawCUBGEe.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMaxKUBGEe.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3OUBGEe.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3KUBGEe.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBA.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

</style>
<style>
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXV0poK5.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXx0poK5.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXd0poK5.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXZ0poK5.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: italic;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9WXh0pg.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WRhyzbi.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459W1hyzbi.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WZhyzbi.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wdhyzbi.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wlhyw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WRhyzbi.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459W1hyzbi.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459WZhyzbi.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wdhyzbi.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Montserrat';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/montserrat/v31/JTUSjIg1_i6t8kCHKm459Wlhyw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAX-k2Qn.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAz-k2Qn.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAT-k2Qn.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAv-k2Qn.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuHT-k2Qn.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuGb-k2Qn.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAf-k2Qn.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAb-k2Qn.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: italic;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFOKCnqEu92Fr1Mu53ZEC9_Vu3r1gIhOszmOClHrs6ljXfMMLoHQuAj-kw.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3GUBGEe.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3iUBGEe.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3CUBGEe.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3-UBGEe.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMawCUBGEe.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMaxKUBGEe.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3OUBGEe.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3KUBGEe.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBA.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3GUBGEe.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3iUBGEe.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3CUBGEe.woff2) format('woff2');
  unicode-range: U+1F00-1FFF;
}
/* greek */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3-UBGEe.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* math */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMawCUBGEe.woff2) format('woff2');
  unicode-range: U+0302-0303, U+0305, U+0307-0308, U+0310, U+0312, U+0315, U+031A, U+0326-0327, U+032C, U+032F-0330, U+0332-0333, U+0338, U+033A, U+0346, U+034D, U+0391-03A1, U+03A3-03A9, U+03B1-03C9, U+03D1, U+03D5-03D6, U+03F0-03F1, U+03F4-03F5, U+2016-2017, U+2034-2038, U+203C, U+2040, U+2043, U+2047, U+2050, U+2057, U+205F, U+2070-2071, U+2074-208E, U+2090-209C, U+20D0-20DC, U+20E1, U+20E5-20EF, U+2100-2112, U+2114-2115, U+2117-2121, U+2123-214F, U+2190, U+2192, U+2194-21AE, U+21B0-21E5, U+21F1-21F2, U+21F4-2211, U+2213-2214, U+2216-22FF, U+2308-230B, U+2310, U+2319, U+231C-2321, U+2336-237A, U+237C, U+2395, U+239B-23B7, U+23D0, U+23DC-23E1, U+2474-2475, U+25AF, U+25B3, U+25B7, U+25BD, U+25C1, U+25CA, U+25CC, U+25FB, U+266D-266F, U+27C0-27FF, U+2900-2AFF, U+2B0E-2B11, U+2B30-2B4C, U+2BFE, U+3030, U+FF5B, U+FF5D, U+1D400-1D7FF, U+1EE00-1EEFF;
}
/* symbols */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMaxKUBGEe.woff2) format('woff2');
  unicode-range: U+0001-000C, U+000E-001F, U+007F-009F, U+20DD-20E0, U+20E2-20E4, U+2150-218F, U+2190, U+2192, U+2194-2199, U+21AF, U+21E6-21F0, U+21F3, U+2218-2219, U+2299, U+22C4-22C6, U+2300-243F, U+2440-244A, U+2460-24FF, U+25A0-27BF, U+2800-28FF, U+2921-2922, U+2981, U+29BF, U+29EB, U+2B00-2BFF, U+4DC0-4DFF, U+FFF9-FFFB, U+10140-1018E, U+10190-1019C, U+101A0, U+101D0-101FD, U+102E0-102FB, U+10E60-10E7E, U+1D2C0-1D2D3, U+1D2E0-1D37F, U+1F000-1F0FF, U+1F100-1F1AD, U+1F1E6-1F1FF, U+1F30D-1F30F, U+1F315, U+1F31C, U+1F31E, U+1F320-1F32C, U+1F336, U+1F378, U+1F37D, U+1F382, U+1F393-1F39F, U+1F3A7-1F3A8, U+1F3AC-1F3AF, U+1F3C2, U+1F3C4-1F3C6, U+1F3CA-1F3CE, U+1F3D4-1F3E0, U+1F3ED, U+1F3F1-1F3F3, U+1F3F5-1F3F7, U+1F408, U+1F415, U+1F41F, U+1F426, U+1F43F, U+1F441-1F442, U+1F444, U+1F446-1F449, U+1F44C-1F44E, U+1F453, U+1F46A, U+1F47D, U+1F4A3, U+1F4B0, U+1F4B3, U+1F4B9, U+1F4BB, U+1F4BF, U+1F4C8-1F4CB, U+1F4D6, U+1F4DA, U+1F4DF, U+1F4E3-1F4E6, U+1F4EA-1F4ED, U+1F4F7, U+1F4F9-1F4FB, U+1F4FD-1F4FE, U+1F503, U+1F507-1F50B, U+1F50D, U+1F512-1F513, U+1F53E-1F54A, U+1F54F-1F5FA, U+1F610, U+1F650-1F67F, U+1F687, U+1F68D, U+1F691, U+1F694, U+1F698, U+1F6AD, U+1F6B2, U+1F6B9-1F6BA, U+1F6BC, U+1F6C6-1F6CF, U+1F6D3-1F6D7, U+1F6E0-1F6EA, U+1F6F0-1F6F3, U+1F6F7-1F6FC, U+1F700-1F7FF, U+1F800-1F80B, U+1F810-1F847, U+1F850-1F859, U+1F860-1F887, U+1F890-1F8AD, U+1F8B0-1F8BB, U+1F8C0-1F8C1, U+1F900-1F90B, U+1F93B, U+1F946, U+1F984, U+1F996, U+1F9E9, U+1FA00-1FA6F, U+1FA70-1FA7C, U+1FA80-1FA89, U+1FA8F-1FAC6, U+1FACE-1FADC, U+1FADF-1FAE9, U+1FAF0-1FAF8, U+1FB00-1FBFF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3OUBGEe.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3KUBGEe.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-stretch: 100%;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/roboto/v49/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBA.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

</style>
</head>
<body>
  <div id="block-wrapper-DN8nDa_FLN8zj77K_JSU0" class="sc-hYYOAP hWFbsJ block-wrapper" scale="0.424247871333964"
    width="639px" height="1017px">
    <div width="639px" height="1017px" backgroundimg="" id="DN8nDa_FLN8zj77K_JSU0" class="sc-gZNqpe farCic noSelected">
      <div id="block-container-DN8nDa_FLN8zj77K_JSU0" data-blockindex="1"
        class="sc-bXrLiJ jIqOHs background-layer graphic-layer" style="opacity: 1; background: rgb(255, 255, 255);">
      </div>
      <div id="PrHltsIpCm6eaRq5sGLvV" data-layer-type="IMAGE" data-layer-index="0" data-block-index="1"
        data-layer-uuid="PrHltsIpCm6eaRq5sGLvV" data-group-uuid="" font-family="" class="graphic-layer"
        style="opacity: 1; width: 672px; height: 1030px; position: absolute; user-select: none; transform: translate(-8.2332px, -5.96756px) rotate(0deg); z-index: 0; border: none;">
        <div class="sc-bCPstD fGmrxQ ge-image-layer" id="image-container-PrHltsIpCm6eaRq5sGLvV"
          style="width: 100%; height: 100%; transform: scale(1, 1); opacity: 0.37; overflow: hidden; transition: transform 0.2s;">
          <div class="container-layer image-container-PrHltsIpCm6eaRq5sGLvV"
            style="width: 672px; height: 1030px; transform: translate(0px, 0px);"><img
              src="https://editors-cdn.template.net/10107550/361dd89a-d5a5-4c22-85e0-aab56f2eb725__Asset161.svg"
              style="width: 100%; height: 100%; left: 0px; top: 0px; position: absolute; opacity: 1; object-fit: fill;">
          </div>
        </div>
      </div>
      <div id="uy3sx5cMP1aqims31U78D" data-layer-type="IMAGE" data-layer-index="1" data-block-index="1"
        data-layer-uuid="uy3sx5cMP1aqims31U78D" data-group-uuid="" font-family="" class="graphic-layer"
        style="opacity: 1; width: 299px; height: 368px; position: absolute; user-select: none; transform: translate(-8.2602px, 648.987px) rotate(0deg); z-index: 1; border: none;">
        <div class="sc-bCPstD tLbjv ge-image-layer" id="image-container-uy3sx5cMP1aqims31U78D"
          style="width: 100%; height: 100%; transform: scale(-1, -1); opacity: 1; overflow: hidden; transition: transform 0.2s;">
          <div class="container-layer image-container-uy3sx5cMP1aqims31U78D"
            style="width: 299px; height: 368px; transform: translate(0px, 0px);"><img
              src="https://editors-cdn.template.net/10107550/81f3058d-6606-4303-ab06-4c90f918e821__Asset160.svg"
              style="width: 100%; height: 100%; left: 0px; top: 0px; position: absolute; opacity: 1; object-fit: fill;">
          </div>
        </div>
      </div>
      <div id="-cEJT-vTbw4j31idRD2S_" data-layer-type="IMAGE" data-layer-index="2" data-block-index="1"
        data-layer-uuid="-cEJT-vTbw4j31idRD2S_" data-group-uuid="" font-family="" class="graphic-layer"
        style="opacity: 1; width: 287px; height: 353px; position: absolute; user-select: none; transform: translate(360.045px, -5.97025px) rotate(0deg); z-index: 2; border: none;">
        <div class="sc-bCPstD fGmrxQ ge-image-layer" id="image-container--cEJT-vTbw4j31idRD2S_"
          style="width: 100%; height: 100%; transform: scale(1, 1); opacity: 1; overflow: hidden; transition: transform 0.2s;">
          <div class="container-layer image-container--cEJT-vTbw4j31idRD2S_"
            style="width: 287px; height: 353px; transform: translate(0px, 0px);"><img
              src="https://editors-cdn.template.net/10107550/df3bcdb6-d1d9-4c09-b4a9-79cbe9d3ab1b__Asset160.svg"
              style="width: 100%; height: 100%; left: 0px; top: 0px; position: absolute; opacity: 1; object-fit: fill;">
          </div>
        </div>
      </div>
      <div id="u3IKpBPwc5GScc82ZzwAA" data-layer-type="LOGO" data-layer-index="3" data-block-index="1"
        data-layer-uuid="u3IKpBPwc5GScc82ZzwAA" data-group-uuid="" font-family="" class="graphic-layer"
        style="opacity: 1; width: 90px; height: 90px; position: absolute; user-select: none; transform: translate(274.468px, 163.691px) rotate(0deg); z-index: 3; border: none;">
        <div class="sc-bCPstD fGmrxQ ge-image-layer" id="image-container-u3IKpBPwc5GScc82ZzwAA"
          style="width: 100%; height: 100%; transform: scale(1, 1); opacity: 1; overflow: hidden; transition: transform 0.2s;">
          <div class="container-layer image-container-u3IKpBPwc5GScc82ZzwAA"
            style="width: 90px; height: 90px; transform: translate(0px, 0px);"><img
              src="https://editors-cdn.template.net/4864797/5c926d52-cf81-4328-8268-e4e898d9123a__1LOGOBLACK.svg"
              style="width: 100%; height: 100%; left: 0px; top: 0px; position: absolute; opacity: 1; object-fit: fill;">
          </div>
        </div>
      </div>
      <div id="saTEfD37idVzW8fnUOYkD" data-layer-type="TEXT" data-layer-index="4" data-block-index="1"
        data-layer-uuid="saTEfD37idVzW8fnUOYkD" data-group-uuid="" font-family="" class="graphic-layer"
        style="opacity: 1; width: 472px; height: auto; position: absolute; user-select: none; transform: translate(91.7911px, 671.039px) rotate(0deg); z-index: 4; font-size: 30.2936px; border: none;">
        <div class="sc-kkLoAj dmcoiH text" id="text-saTEfD37idVzW8fnUOYkD" contenteditable="false"
          style="font-style: normal; font-weight: normal; color: rgb(20, 48, 66); text-align: center; line-height: 1; text-decoration: none; letter-spacing: normal; text-transform: none; pointer-events: auto;">
        </div>
      </div>
      <div id="dZIvv7-hB_VJJe4VypBJ7" data-layer-type="TEXT" data-layer-index="5" data-block-index="1"
     data-layer-uuid="dZIvv7-hB_VJJe4VypBJ7" data-group-uuid="" font-family="" class="graphic-layer"
     style="opacity: 1; width: 368px; height: auto; position: absolute; user-select: none; 
            transform: translate(135.516px, 374.794px) rotate(0deg); z-index: 5; font-size: 30.2936px; border: none;">

    <div class="sc-kkLoAj dmcoiH text" id="text-dZIvv7-hB_VJJe4VypBJ7" contenteditable="false"
     style="font-style: normal; font-weight: normal; color: rgb(20, 48, 66); text-align: center; line-height: 1.6;">

    <p><strong>S/O:</strong> <?php echo !empty($student['father_name']) ? htmlspecialchars($student['father_name']) : 'Father Name'; ?></p>

    <p><strong>DOB:</strong> <?php echo !empty($student['dob']) ? htmlspecialchars($student['dob']) : 'YYYY/MM/DD'; ?></p>

    <p><strong>Caste:</strong> <?php echo !empty($student['caste']) ? htmlspecialchars($student['caste']) : 'N/A'; ?></p>

    <p><strong>Religion:</strong> <?php echo !empty($student['religion']) ? htmlspecialchars($student['religion']) : 'N/A'; ?></p>

    <p style="margin: 0; font-weight: normal; color: #143042;">
        <strong>Gender:</strong> <?php echo !empty($student['gender']) ? htmlspecialchars($student['gender']) : 'N/A'; ?>
    </p>

    <p><strong>Phone:</strong> <?php echo !empty($student['phone']) ? htmlspecialchars($student['phone']) : 'N/A'; ?></p>

    <!-- Added Current School -->
    <p><strong>Current School:</strong> <?php echo !empty($student['current_school']) ? htmlspecialchars($student['current_school']) : 'N/A'; ?></p>

    <hr style="margin: 10px auto; width: 80%; border: 1px dashed #143042; opacity: 0.5;">

</div>

</div>

      <div style="position: absolute; right: 1rem; bottom: 1rem; z-index: 99;">
        <div class="sc-hErMeh deOvKO watermark-action" style="display: block"><span><svg width="91.28571428571429"
              height="auto" viewBox="0 0 144 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M18.0419 14.623V23.6191H15.2592V14.623H12V12.2861H21.298V14.623H18.0419Z" fill="#1E0DFF"></path>
              <path
                d="M22.575 23.6191V12.2861H30.3267V14.591H25.2571V16.7362H30.0443V18.9333H25.2571V21.2862H30.6142V23.6231L22.575 23.6191Z"
                fill="#1E0DFF"></path>
              <path
                d="M42.9098 23.6191L42.9748 15.5997H42.926L39.9289 23.6191H37.9753L35.0605 15.5997H35.0117L35.0767 23.6191H32.4546V12.2861H36.4168L39.042 19.5535H39.107L41.6175 12.2861H45.6457V23.6191H42.9098Z"
                fill="#1E0DFF"></path>
              <path
                d="M56.7516 15.7757C56.7516 16.4374 56.6269 16.995 56.3777 17.4484C56.1387 17.8911 55.7917 18.2686 55.3678 18.547C54.9203 18.8346 54.4237 19.0406 53.9018 19.1552C53.3356 19.2845 52.756 19.3488 52.1747 19.3469H50.792V23.6213H48.0072V12.2863H52.2417C52.8358 12.2823 53.4284 12.3439 54.0085 12.47C54.5198 12.5776 55.006 12.7784 55.442 13.0622C55.8505 13.3341 56.1825 13.7031 56.4072 14.1348C56.6368 14.5782 56.7516 15.1252 56.7516 15.7757ZM53.9668 15.7916C53.9766 15.5622 53.9203 15.3348 53.8043 15.1355C53.6967 14.966 53.5448 14.828 53.3644 14.736C53.1684 14.6366 52.9563 14.5717 52.7375 14.5443C52.4975 14.5119 52.2554 14.4959 52.0131 14.4963H50.794V17.1688H51.9664C52.2174 17.1698 52.4681 17.1484 52.7152 17.1049C52.941 17.0673 53.1586 16.9916 53.3583 16.8812C53.5422 16.7799 53.6965 16.6337 53.8063 16.4568C53.9218 16.254 53.9781 16.0238 53.9689 15.7916H53.9668Z"
                fill="#1E0DFF"></path>
              <path
                d="M75.3642 23.6191L74.4691 21.394H70.007L69.1597 23.6191H66.1312L70.9681 12.2861H73.6706L78.4588 23.6191H75.3642ZM72.2706 15.3141L70.8046 19.2089H73.7031L72.2706 15.3141Z"
                fill="#1E0DFF"></path>
              <path d="M83.3762 14.623V23.6191H80.5915V14.623H77.3333V12.2861H86.6324V14.623H83.3762Z" fill="#1E0DFF">
              </path>
              <path
                d="M87.9007 23.6191V12.2861H95.6525V14.591H90.5879V16.7362H95.3751V18.9333H90.5879V21.2862H95.9451V23.6231L87.9007 23.6191Z"
                fill="#1E0DFF"></path>
              <path
                d="M99.5967 22.8511C99.5967 23.0742 99.5094 23.2887 99.3528 23.4503C99.2703 23.5337 99.1716 23.6 99.0625 23.6452C98.9534 23.6905 98.8362 23.7138 98.7179 23.7138C98.5995 23.7138 98.4823 23.6905 98.3732 23.6452C98.2642 23.6 98.1655 23.5337 98.0829 23.4503C97.9264 23.2887 97.8391 23.0742 97.8391 22.8511C97.8391 22.628 97.9264 22.4134 98.0829 22.2519C98.1653 22.1682 98.264 22.1017 98.3731 22.0562C98.4821 22.0108 98.5994 21.9874 98.7179 21.9874C98.8363 21.9874 98.9536 22.0108 99.0627 22.0562C99.1718 22.1017 99.2704 22.1682 99.3528 22.2519C99.5095 22.4133 99.5969 22.6279 99.5967 22.8511Z"
                fill="#1E0DFF"></path>
              <path
                d="M110.539 21.9383H110.572V12.2861H111.744V23.6191H110.278L103.573 13.87H103.54V23.6191H102.368V12.2861H103.834L110.539 21.9383Z"
                fill="#1E0DFF"></path>
              <path
                d="M115.98 22.5945H122.151V23.6191H114.807V12.2861H121.956V13.3097H115.98V17.2046H121.567V18.2282H115.98V22.5945Z"
                fill="#1E0DFF"></path>
              <path d="M128.141 23.6191H126.969V13.3097H123.108V12.2861H132V13.3097H128.139L128.141 23.6191Z"
                fill="#1E0DFF"></path>
              <path d="M61.2297 21.2333V12.2852H58.4287V23.6192H64.3965L65.4144 21.2333H61.2297Z" fill="#1E0DFF"></path>
            </svg></span></div>
      </div>
    </div>
  </div>
</body>
</html>