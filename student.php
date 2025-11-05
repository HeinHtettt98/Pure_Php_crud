<?php
$connect = mysqli_connect('localhost', 'root', '', 'me_school');
if (!$connect) {
    die(mysqli_connect_errno());
}
?>
<?php include('./template/header.php'); ?>
<?php include('./template/sideBar.php'); ?>
<section class="flex justify-end">
    <div class=" w-8/12 space-y-3 bg-gray-200 mr-40 py-2 px-4">
        <h1 class="text-2xl font-semibold text-blue-700">School's Student</h1>
        <form action="./student/student_create.php" class="w-8/12" method="POST">
            <div class=" flex justify-between w-full">
                <div class=" w-5/12 space-y-4">
                    <div>
                        <label for="name" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Name</label>
                        <input type="text" name="name" id="name" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
                    </div>
                    <div>
                        <label for="email" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Email</label>
                        <input type="email" name="email" id="email" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="eg-john@gmaim.com">
                    </div>
                    <div>
                        <label for="ph_number" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">ph_number</label>
                        <input type="text" name="ph_number" id="ph_number" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="09xxxxxxxx">
                    </div>
                </div>
                <div class=" w-5/12 space-y-4">
                    <div>
                        <label for="date_of_birth" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
                    </div>
                    <div>
                        <label for="address" class="block mb-2 text-base font-medium text-gray-900 dark:text-white">Address</label>
                        <input type="text" name="address" id="address" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="">
                    </div>
                </div>
            </div>
            <p id="helper-text-explanation" class="mt-2 text-sm text-gray-s500 dark:text-gray-400">We’ll never share your details. Read our <a href="#" class="font-medium text-blue-600 hover:underline dark:text-blue-500">Privacy Policy</a>.</p>
            <button type="submit" class="py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Insert</button>
        </form>
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            .No
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Ph Number
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Birthday
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Address
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span class="sr-only">Edit</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM students";
                    $indexQu = mysqli_query($connect, $sql);
                    if (!$indexQu) {
                        die(mysqli_connect_errno());
                    };
                    while ($row = mysqli_fetch_assoc($indexQu)):
                    ?>
                        <tr class="bg-gray-200 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                <?= $row['id']  ?>
                            </th>
                            <td class="px-6 py-4">
                                <?= $row['name']  ?>
                            </td>
                            <td class="px-6 py-4">
                                <?= $row['ph_number']  ?>
                            </td>
                            <td class="px-6 py-4">
                                <?= $row['email']  ?>
                            </td>
                            <td class="px-6 py-4">
                                <?= $row['date_of_birth']  ?>
                            </td>
                            <td class="px-6 py-4">
                                <?= $row['address']  ?>
                            </td>
                            <td class="px-6 space-x-3 py-4 text-right">
                                <a href="./student_editForm.php?id=<?= $row['id'] ?>" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <a href="./student/student_delete.php?row-id=<?= $row['id'] ?>" class="font-medium text-red-600 dark:text-red-500 hover:underline">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile ?>
                </tbody>
            </table>
        </div>

    </div>
</section>
<?php include('./template/footer.php'); ?>