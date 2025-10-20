<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Image Viewer</title>
    <script src="https://aframe.io/releases/1.2.0/aframe.min.js"></script>
</head>
<body style="margin: 0; overflow: hidden;">
    <a-scene>
        <a-assets>
            <img id="room-texture" src="./images/badroom/img14.jpg">
        </a-assets>

        <!-- Bigger Image as a 3D Plane -->
        <a-plane 
            src="#room-texture" 
            position="0 1 -4" 
            width="6" height="3" 
            rotation="0 0 0">
        </a-plane>

        <!-- Camera (Removed Red Circle) -->
        <a-entity position="0 1.6 4">
            <a-camera></a-camera>
        </a-entity>

        <a-light type="directional" position="2 4 2" intensity="1"></a-light>
    </a-scene>
</body>
</html>
