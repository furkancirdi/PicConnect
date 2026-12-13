<?php
session_start();
require "db.php";

if (!validSession()) {
	header("Location: login.php");
	exit;
}

$userId = $_SESSION["user"]["user_id"];

if (isset($_POST['delete_id'])) {
	// Only the owner of the post can delete it
	$stmt = $db->prepare("SELECT post_img FROM posts WHERE id = ? AND user_id = ?");
	$stmt->execute([$_POST['delete_id'], $userId]);
	$post = $stmt->fetch();

	if ($post) {
		deletePost($_POST['delete_id']);

		// Remove the post's photo from the images folder
		$img = basename($post["post_img"]);
		if ($img !== "" && file_exists("images/" . $img)) {
			unlink("images/" . $img);
		}
		$_SESSION['status'] = "Post deleted successfully";
	}
	header("Location: profile.php");
	exit;
}


if (isset($_POST['friend_id'])) {
	// Only someone who is part of the friendship can remove it
	$stmt = $db->prepare("SELECT * FROM friends WHERE friend_id = ? AND (follower_id = ? OR followed_id = ?)");
	$stmt->execute([$_POST['friend_id'], $userId, $userId]);
	$rs = $stmt->fetch();

	if ($rs) {
		$stmt2 = $db->prepare("INSERT INTO notification (to_user_id, from_user_id, message) VALUES (?,?,?) ");
		$stmt2->execute([$rs["follower_id"], $rs["followed_id"], "Removed you from followers"]);

		deleteFriend($_POST['friend_id']);
	}
	header("Location: profile.php");
	exit;
}
