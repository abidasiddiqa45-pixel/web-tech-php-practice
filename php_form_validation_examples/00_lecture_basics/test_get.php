<?php
echo "Study " . htmlspecialchars($_GET['subject'] ?? "") . " at " . htmlspecialchars($_GET['web'] ?? "");
