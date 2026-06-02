<!-- Signup Section (New, hidden by default) -->
    <section id="signupSection" class="container mx-auto px-6 py-12 hidden">
        <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10">
            <h2 class="text-3xl font-semibold text-gray-800 mb-6 text-center">Create Account</h2>
            
            <div class="space-y-5">
                <div>
                    <label for="signupStudentId" class="block text-md font-medium text-gray-700 mb-2">Student ID</label>
                    <input type="text" id="signupStudentId" placeholder="Aapka university ID" class="w-full p-3 text-lg border-2 border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition">
                </div>
                <div>
                    <label for="signupPassword" class="block text-md font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="signupPassword" placeholder="Naya password banayein" class="w-full p-3 text-lg border-2 border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition">
                </div>
                <div>
                    <label for="confirmPassword" class="block text-md font-medium text-gray-700 mb-2">Confirm Password</label>
                    <input type="password" id="confirmPassword" placeholder="Password dobara likhein" class="w-full p-3 text-lg border-2 border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition">
                </div>
                
                <button id="signupBtn" class="w-full bg-green-600 text-white font-bold text-lg py-3 px-6 rounded-lg shadow-md hover:bg-green-700 transition duration-300">
                    Sign Up
                </button>

                <p id="signupError" class="text-red-600 text-center"></p>

                <p class="text-sm text-gray-600 text-center pt-4">
                    Already have an account? 
                    <a href="#" id="showLogin" class="font-medium text-green-600 hover:text-green-700">
                        Login
                    </a>
                </p>
            </div>
        </div>
    </section>