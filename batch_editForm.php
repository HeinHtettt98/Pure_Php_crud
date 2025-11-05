<?php
include('./template/connectDatabase.php');
$id = $_GET['id'];
$sql = "SELECT * FROM batch WHERE id=$id";
$query = mysqli_query($connect, $sql); // working state 
$row = mysqli_fetch_assoc($query); // getting | fetching the row data
?>
<?php include('./template/header.php'); ?>
<?php include('./template/sideBar.php'); ?>
<section class="flex justify-end">
    <div class=" w-8/12 space-y-3 bg-gray-200 mr-40 py-2 px-4">
        <h1 class="text-2xl font-semibold text-blue-700">Edit Batch</h1>
        <form action="./batch/batch_update.php?id=<?= $row['id'] ?>" class="w-8/12" method="POST">
            <div class=" flex justify-between w-full">
                <div class=" w-5/12 space-y-4">
                    <div>
                        <label for="name" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Name</label>
                        <input type="text" value="<?= $row['name'] ?>" name="name" id="name" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="batch-31">
                    </div>
                    <div>
                        <label for="count" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Student'count</label>
                        <input type="text" value="<?= $row['count'] ?>" name="count" id="count" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
                    </div>
                    <div>
                        <label for="registration" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Is Registration Open?</label>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center">
                                <input id="default-radio-1" type="radio" value="1" name="registration" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 ">
                                <label for="default-radio-1" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Yes</label>
                            </div>
                            <div class="flex items-center">
                                <input checked id="default-radio-2" type="radio" value="0" name="registration" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 ">
                                <label for="default-radio-2" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class=" w-5/12 space-y-4">
                    <div>
                        <label for="start_time" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Start Time</label>
                        <input type="text" value="<?= $row['start_time'] ?>" name="start_time" id="start_time" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
                    </div>
                    <div>
                        <label for="end_time" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">End Time</label>
                        <input type="text" value="<?= $row['end_time'] ?>" name="end_time" id="end_time" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
                    </div>
                    <div>
                        <label for="start_date" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Start Date</label>
                        <input type="date" value="<?= $row['start_date'] ?>" name="start_date" id="start_date" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
                    </div>
                </div>
            </div>
            <input type="hidden" value="<?= $row['id'] ?>" name="id">


            <p id="helper-text-explanation" class="mt-2 text-sm text-gray-s500 dark:text-gray-400">We’ll never share your details. Read our <a href="#" class="font-medium text-blue-600 hover:underline dark:text-blue-500">Privacy Policy</a>.</p>
            <div>
                <button type="submit" class="py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Update</button>
                <a href="./batch.php" type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Back</a>
            </div>
        </form>
    </div>
</section>
<?php include('./template/footer.php'); ?>