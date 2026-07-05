console.log("STREAMFLIX READY");

function confirmDelete(id) {
    let conf = confirm("Yakin ingin menghapus movie?");

    if(conf) {
        window.location = "delete_movie.php?id=" + id;
    }
}