<?php

$id = $_GET['id'];

if (!empty($id)) {

	$data = $db->get("pengumuman", ['id' => $id]);
	if ($data['gambar'] != "") {
		unlink("../assets/img2/$data[gambar]");
	}

	$db->del("pengumuman", ['id' => $id]);
	echo "<script>window.location.assign('./?page=pengumuman');</script>";
}