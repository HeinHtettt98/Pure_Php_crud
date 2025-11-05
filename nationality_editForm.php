<?php
$connect = mysqli_connect('localhost', 'root', '', 'me_school');
if (!$connect) {
    die(mysqli_connect_errno());
}
$id = $_GET['id'];
$sql = "SELECT * FROM nationality WHERE id=$id";
$query = mysqli_query($connect, $sql);
$row = mysqli_fetch_assoc($query);
?>
<?php include('./template/header.php'); ?>
<?php include('./template/sideBar.php'); ?>
<section class="flex justify-end">
    <div class=" w-8/12 space-y-3 bg-gray-200 mr-40 py-2 px-4">
        <h1 class="text-2xl font-semibold text-blue-700">Edit Nationality</h1>
        <form action="./nationality/nationality_update.php" class="max-w-sm" method="POST">
            <input type="hidden" value="<?= $row['id'] ?>" name="id">
            <div>
                <label for="father_name" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">father_name</label>
                <input type="text" value="<?= $row['father_name'] ?>" name="father_name" id="father_name" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Burmkes,India,china...">
            </div>
            <div>
                <label for="idNumber" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Id Number</label>
                <input type="text" value="<?= $row['idNumber'] ?>" name="idNumber" id="idNumber" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
            </div>
              <div>
                <label for="date_of_birth" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Date Of Bith</label>
                <input type="text" value="<?= $row['date_of_birth'] ?>" name="date_of_birth" id="date_of_birth" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
            </div>
              <div>
                <label for="name" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Name</label>
                <input type="text" value="<?= $row['name'] ?>" name="name" id="name" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
            </div>
            <div>
                <label for="height" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Height</label>
                <input type="text" value="<?= $row['height'] ?>" name="height" id="height" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
            </div>
            <div>
                <label for="ph_number" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">ph_number</label>
                <input type="text" name="ph_number" value="<?= $row['ph_number'] ?>" id="ph_number" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
            </div>
            <p id="helper-text-explanation" class="mt-2 text-sm text-gray-s500 dark:text-gray-400">We’ll never share your details. Read our <a href="#" class="font-medium text-blue-600 hover:underline dark:text-blue-500">Privacy Policy</a>.</p>
            <div>
                <button type="submit" class="py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Update</button>
                <a href="./nationality.php" type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Back</a>
            </div>
        </form>
    </div>
</section>
<?php include('./template/footer.php'); ?>