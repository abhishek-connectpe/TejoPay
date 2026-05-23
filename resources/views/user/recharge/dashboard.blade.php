@extends('layouts.user.app')
@section('title','Recharge Dashboard')

@section('style')

@endsection

@section('content')
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center gap-3">
                    <div class="bg-green-600 rounded-lg p-3">
                        <i class="bi bi-credit-card-2-front text-white text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900">BBPS API Integration</h4>
                        <small class="text-gray-500">Bharat Bill Payment System</small>
                    </div>
                </div>
                <div class="text-right">
                    <small class="text-gray-500 block text-sm">API Status</small>
                    <span class="inline-block bg-green-500 text-white text-sm font-semibold px-3 py-1 rounded">Active</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Tabs Navigation -->
        <div class="bg-white rounded-lg shadow-sm mb-6">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6">
                    <button onclick="showTab('overview')" id="tab-overview" class="tab-button py-4 border-b-2 border-green-600 text-green-600 font-medium text-sm">
                        <i class="bi bi-grid me-2"></i>Overview
                    </button>
                    <button onclick="showTab('categories')" id="tab-categories" class="tab-button py-4 border-b-2 border-transparent text-gray-500 font-medium text-sm hover:text-gray-700">
                        <i class="bi bi-collection me-2"></i>Categories
                    </button>
                    <button onclick="showTab('transactions')" id="tab-transactions" class="tab-button py-4 border-b-2 border-transparent text-gray-500 font-medium text-sm hover:text-gray-700">
                        <i class="bi bi-list-check me-2"></i>Transactions
                    </button>
                    <button onclick="showTab('api-config')" id="tab-api-config" class="tab-button py-4 border-b-2 border-transparent text-gray-500 font-medium text-sm hover:text-gray-700">
                        <i class="bi bi-gear me-2"></i>API Config
                    </button>
                </nav>
            </div>
        </div>

        <!-- Tab Content -->
        <div id="tab-content">
            <!-- Overview Tab -->
            <div id="content-overview" class="tab-content">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-6 text-white shadow-lg">
                        <div class="flex justify-between items-start mb-2">
                            <i class="bi bi-graph-up-arrow text-4xl opacity-90"></i>
                            <i class="bi bi-trending-up text-xl"></i>
                        </div>
                        <small class="text-green-100">Total Transactions</small>
                        <h2 class="text-3xl font-bold mt-2">15,234</h2>
                    </div>
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <i class="bi bi-check-circle text-green-600 text-4xl mb-2 block"></i>
                        <small class="text-gray-600">Success Rate</small>
                        <h2 class="text-3xl font-bold text-gray-900 mt-2">98.5%</h2>
                    </div>
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <i class="bi bi-wallet2 text-blue-600 text-4xl mb-2 block"></i>
                        <small class="text-gray-600">Total Volume</small>
                        <h2 class="text-3xl font-bold text-gray-900 mt-2">₹ 45.67 Cr</h2>
                    </div>
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <i class="bi bi-clock text-orange-600 text-4xl mb-2 block"></i>
                        <small class="text-gray-600">Avg Response Time</small>
                        <h2 class="text-3xl font-bold text-gray-900 mt-2">1.2s</h2>
                    </div>
                </div>

                <!-- Transaction Status -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="bi bi-check-circle text-green-600 text-4xl"></i>
                            </div>
                            <div>
                                <small class="text-gray-600">Success</small>
                                <h3 class="text-2xl font-bold text-gray-900">14,961</h3>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="bg-orange-100 p-3 rounded-lg">
                                <i class="bi bi-clock text-orange-600 text-4xl"></i>
                            </div>
                            <div>
                                <small class="text-gray-600">Pending</small>
                                <h3 class="text-2xl font-bold text-gray-900">45</h3>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="bg-red-100 p-3 rounded-lg">
                                <i class="bi bi-x-circle text-red-600 text-4xl"></i>
                            </div>
                            <div>
                                <small class="text-gray-600">Failed</small>
                                <h3 class="text-2xl font-bold text-gray-900">228</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categories Tab -->
            <div id="content-categories" class="tab-content hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-yellow-500 text-white p-4 rounded-lg text-3xl">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                </div>
                                <span class="bg-gray-100 text-gray-600 text-sm px-3 py-1 rounded">#1</span>
                            </div>
                            <h5 class="text-xl font-bold text-gray-900 mb-3">Electricity</h5>
                            <div class="flex justify-between mb-2">
                                <small class="text-gray-600">Transactions</small>
                                <strong class="text-gray-900">3,450</strong>
                            </div>
                            <div class="flex justify-between mb-4">
                                <small class="text-gray-600">Volume</small>
                                <strong class="text-green-600">₹ 12.45 L</strong>
                            </div>
                            <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-blue-500 text-white p-4 rounded-lg text-3xl">
                                    <i class="bi bi-droplet-fill"></i>
                                </div>
                                <span class="bg-gray-100 text-gray-600 text-sm px-3 py-1 rounded">#2</span>
                            </div>
                            <h5 class="text-xl font-bold text-gray-900 mb-3">Water</h5>
                            <div class="flex justify-between mb-2">
                                <small class="text-gray-600">Transactions</small>
                                <strong class="text-gray-900">2,180</strong>
                            </div>
                            <div class="flex justify-between mb-4">
                                <small class="text-gray-600">Volume</small>
                                <strong class="text-green-600">₹ 5.67 L</strong>
                            </div>
                            <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-orange-500 text-white p-4 rounded-lg text-3xl">
                                    <i class="bi bi-fire"></i>
                                </div>
                                <span class="bg-gray-100 text-gray-600 text-sm px-3 py-1 rounded">#3</span>
                            </div>
                            <h5 class="text-xl font-bold text-gray-900 mb-3">Gas</h5>
                            <div class="flex justify-between mb-2">
                                <small class="text-gray-600">Transactions</small>
                                <strong class="text-gray-900">1,890</strong>
                            </div>
                            <div class="flex justify-between mb-4">
                                <small class="text-gray-600">Volume</small>
                                <strong class="text-green-600">₹ 7.23 L</strong>
                            </div>
                            <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-purple-500 text-white p-4 rounded-lg text-3xl">
                                    <i class="bi bi-tv"></i>
                                </div>
                                <span class="bg-gray-100 text-gray-600 text-sm px-3 py-1 rounded">#4</span>
                            </div>
                            <h5 class="text-xl font-bold text-gray-900 mb-3">DTH</h5>
                            <div class="flex justify-between mb-2">
                                <small class="text-gray-600">Transactions</small>
                                <strong class="text-gray-900">4,234</strong>
                            </div>
                            <div class="flex justify-between mb-4">
                                <small class="text-gray-600">Volume</small>
                                <strong class="text-green-600">₹ 8.90 L</strong>
                            </div>
                            <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-green-500 text-white p-4 rounded-lg text-3xl">
                                    <i class="bi bi-phone"></i>
                                </div>
                                <span class="bg-gray-100 text-gray-600 text-sm px-3 py-1 rounded">#5</span>
                            </div>
                            <h5 class="text-xl font-bold text-gray-900 mb-3">Mobile</h5>
                            <div class="flex justify-between mb-2">
                                <small class="text-gray-600">Transactions</small>
                                <strong class="text-gray-900">5,680</strong>
                            </div>
                            <div class="flex justify-between mb-4">
                                <small class="text-gray-600">Volume</small>
                                <strong class="text-green-600">₹ 15.34 L</strong>
                            </div>
                            <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-indigo-500 text-white p-4 rounded-lg text-3xl">
                                    <i class="bi bi-wifi"></i>
                                </div>
                                <span class="bg-gray-100 text-gray-600 text-sm px-3 py-1 rounded">#6</span>
                            </div>
                            <h5 class="text-xl font-bold text-gray-900 mb-3">Broadband</h5>
                            <div class="flex justify-between mb-2">
                                <small class="text-gray-600">Transactions</small>
                                <strong class="text-gray-900">2,100</strong>
                            </div>
                            <div class="flex justify-between mb-4">
                                <small class="text-gray-600">Volume</small>
                                <strong class="text-green-600">₹ 6.45 L</strong>
                            </div>
                            <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transactions Tab -->
            <div id="content-transactions" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h5 class="text-xl font-bold text-gray-900">Recent Transactions</h5>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Biller</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">TXN001234</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Electricity - MSEB</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₹ 2,450</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Success</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2 mins ago</td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">TXN001235</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Mobile - Airtel</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₹ 599</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Success</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5 mins ago</td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">TXN001236</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">DTH - Tata Sky</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₹ 850</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">Pending</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">8 mins ago</td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">TXN001237</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Water - Municipal</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₹ 1,200</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Failed</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">12 mins ago</td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">TXN001238</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Gas - Indraprastha</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₹ 3,400</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Success</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">15 mins ago</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- API Config Tab -->
            <div id="content-api-config" class="tab-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h5 class="text-xl font-bold text-gray-900">API Configuration</h5>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Base URL</label>
                                <input type="text" value="https://api.bbps.in/v1" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">API Key</label>
                                <input type="password" value="sk_live_xxxxxxxxxxxxxxxxxx" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Merchant ID</label>
                                <input type="text" value="RAFI_FINTECH_001" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
                            </div>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex justify-between items-center">
                                <span class="text-sm font-semibold text-gray-700">Webhook Status</span>
                                <span class="bg-green-500 text-white text-sm font-semibold px-3 py-1 rounded">Enabled</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h5 class="text-xl font-bold text-gray-900">API Endpoints</h5>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">Fetch Billers</div>
                                        <code class="text-xs text-gray-500">/api/v1/billers</code>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded mb-1">Active</span>
                                        <div class="text-xs text-gray-500">45,234 calls</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">Bill Fetch</div>
                                        <code class="text-xs text-gray-500">/api/v1/bill/fetch</code>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded mb-1">Active</span>
                                        <div class="text-xs text-gray-500">23,456 calls</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">Bill Payment</div>
                                        <code class="text-xs text-gray-500">/api/v1/bill/pay</code>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded mb-1">Active</span>
                                        <div class="text-xs text-gray-500">15,234 calls</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">Transaction Status</div>
                                        <code class="text-xs text-gray-500">/api/v1/transaction/status</code>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded mb-1">Active</span>
                                        <div class="text-xs text-gray-500">18,900 calls</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">Payment Validation</div>
                                        <code class="text-xs text-gray-500">/api/v1/payment/validate</code>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded mb-1">Active</span>
                                        <div class="text-xs text-gray-500">15,234 calls</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('border-green-600', 'text-green-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab content
            document.getElementById('content-' + tabName).classList.remove('hidden');
            
            // Add active class to selected tab button
            const activeButton = document.getElementById('tab-' + tabName);
            activeButton.classList.remove('border-transparent', 'text-gray-500');
            activeButton.classList.add('border-green-600', 'text-green-600');
        }
    </script>
</body>





@endsection

@section('scripts')
<script>
    var aepsGraphsUrl = `{{url('graphs/aeps')}}`;
</script>
<script src="{{asset('common.js')}}"></script>
<script src="{{asset('user-js/dashboard-aeps.js')}}"></script>
@endsection