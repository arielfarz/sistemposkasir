@extends('layouts.app')

@section('title', 'POS Kasir')

@section('styles')
<style>
    /* Custom thin scrollbar for product list and cart */
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 3px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background-color: #f1f5f9;
    }
</style>
@endsection

@section('content')
<div class="h-[calc(100vh-10rem)] flex flex-col lg:flex-row gap-6 -mt-4" 
     x-data="posApp()" 
     x-init="init()">
    
    <!-- Left Pane: Product Catalog (takes 7/12 width on desktop) -->
    <div class="flex-1 flex flex-col bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden p-6">
        <!-- Search & Category Bar -->
        <div class="space-y-4 flex-shrink-0">
            <div class="flex flex-col sm:flex-row gap-4 items-center justify-between">
                <h2 class="text-xl font-bold text-slate-800">Katalog Menu</h2>
                
                <!-- Search input -->
                <div class="relative w-full sm:w-80">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-barcode text-base"></i>
                    </div>
                    <input type="text" x-model="searchQuery" 
                           class="block w-full pl-10 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 transition-all font-medium"
                           placeholder="Cari nama atau SCAN BARCODE...">
                </div>
            </div>

            <!-- Category Tab List -->
            <div class="flex space-x-2 overflow-x-auto pb-2 custom-scroll">
                <button type="button" @click="activeCategory = null"
                        class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all"
                        :class="activeCategory === null ? 'bg-primary-600 text-white shadow-md shadow-primary-500/20' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    Semua Kategori
                </button>
                <template x-for="cat in categories" :key="cat.id">
                    <button type="button" @click="activeCategory = cat.id"
                            class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all"
                            :class="activeCategory === cat.id ? 'bg-primary-600 text-white shadow-md shadow-primary-500/20' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            x-text="cat.name">
                    </button>
                </template>
            </div>
        </div>

        <!-- Product Grid list -->
        <div class="flex-grow overflow-y-auto mt-6 pr-1 custom-scroll">
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
                <template x-for="product in filteredProducts()" :key="product.id">
                    <div class="bg-slate-50 border border-slate-200/50 rounded-2xl p-3 flex flex-col justify-between hover:shadow-md hover:border-primary-200 cursor-pointer transition-all duration-200 group"
                         @click="addToCart(product)">
                        
                        <!-- Product image or placeholder -->
                        <div class="aspect-square bg-white rounded-xl border border-slate-200/50 flex items-center justify-center text-slate-400 overflow-hidden mb-3 relative">
                            <template x-if="product.image">
                                <img :src="'/' + product.image" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-255 transition-all">
                            </template>
                            <template x-if="!product.image">
                                <i class="fa-solid fa-burger text-2xl"></i>
                            </template>
                            
                            <!-- Stock Indicator Badge -->
                            <span class="absolute bottom-2 right-2 inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold ring-1 ring-inset"
                                  :class="product.stock < product.min_stock ? 'bg-rose-50 text-rose-700 ring-rose-650/10' : 'bg-slate-900/80 text-white ring-white/10'">
                                Stok: <span x-text="product.stock"></span>
                            </span>
                        </div>

                        <!-- Product detail -->
                        <div>
                            <span class="block text-[10px] font-mono font-bold text-slate-400 uppercase" x-text="product.sku"></span>
                            <span class="block text-sm font-bold text-slate-800 leading-tight mt-0.5 truncate" x-text="product.name"></span>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-sm font-extrabold text-primary-600" x-text="formatRupiah(product.price)"></span>
                                <div class="h-7 w-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center border border-primary-100 group-hover:bg-primary-600 group-hover:text-white transition-all">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </div>
                            </div>
                        </div>

                    </div>
                </template>
            </div>
            
            <!-- Empty state -->
            <div class="flex flex-col items-center justify-center h-full text-slate-400 font-medium py-16" x-show="filteredProducts().length === 0" x-cloak>
                <i class="fa-solid fa-ban text-4xl mb-3"></i>
                <span>Menu tidak ditemukan atau stok kosong.</span>
            </div>
        </div>
    </div>

    <!-- Right Pane: Cart & Total (takes 5/12 width on desktop) -->
    <div class="w-full lg:w-96 xl:w-[450px] flex flex-col bg-slate-900 rounded-3xl overflow-hidden shadow-xl text-white">
        
        <!-- Customer selector -->
        <div class="p-6 border-b border-slate-800 space-y-4 flex-shrink-0">
            <h3 class="font-bold text-lg flex items-center"><i class="fa-solid fa-shopping-basket mr-2.5 text-primary-500"></i> Keranjang POS</h3>
            
            <div class="grid grid-cols-1 gap-2">
                <label class="block text-[10px] font-bold text-slate-400 uppercase">Pelanggan</label>
                <select x-model="customerId" 
                        class="block w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 text-slate-200 transition-all">
                    <option value="">Walk-in Customer (Umum)</option>
                    <template x-for="cust in customers" :key="cust.id">
                        <option :value="cust.id" x-text="cust.name + ' (' + cust.points + ' Poin)'"></option>
                    </template>
                </select>
            </div>
        </div>

        <!-- Cart List (flex-grow) -->
        <div class="flex-grow overflow-y-auto p-6 space-y-4 custom-scroll">
            <template x-for="item in cart" :key="item.product_id">
                <div class="flex items-center justify-between p-3 bg-slate-800 border border-slate-700/50 rounded-2xl relative">
                    <div class="flex-grow pr-3">
                        <span class="block text-[10px] font-mono font-semibold text-slate-450 text-slate-400 uppercase" x-text="item.sku"></span>
                        <span class="block text-sm font-bold text-slate-100 mt-0.5 truncate max-w-[200px]" x-text="item.name"></span>
                        <span class="block text-xs font-semibold text-primary-400 mt-1" x-text="formatRupiah(item.price)"></span>
                    </div>

                    <!-- Quantity controls -->
                    <div class="flex items-center space-x-2 flex-shrink-0">
                        <button type="button" @click="decrementQty(item)"
                                class="h-8 w-8 rounded-lg bg-slate-750 bg-slate-700 text-slate-200 hover:bg-slate-650 hover:text-white flex items-center justify-center font-bold text-sm transition-colors">
                            -
                        </button>
                        <span class="w-8 text-center text-sm font-bold text-white" x-text="item.qty"></span>
                        <button type="button" @click="incrementQty(item)"
                                class="h-8 w-8 rounded-lg bg-slate-750 bg-slate-700 text-slate-200 hover:bg-slate-650 hover:text-white flex items-center justify-center font-bold text-sm transition-colors">
                            +
                        </button>
                    </div>

                    <!-- Price subtotal -->
                    <div class="text-right pl-4 flex-shrink-0 min-w-[80px]">
                        <span class="block text-sm font-extrabold text-white" x-text="formatRupiah(item.price * item.qty)"></span>
                        <button type="button" @click="removeFromCart(item.product_id)"
                                class="text-rose-400 hover:text-rose-300 text-xs mt-1 transition-colors">
                            Hapus
                        </button>
                    </div>
                </div>
            </template>

            <!-- Cart Empty State -->
            <div class="flex flex-col items-center justify-center h-full text-slate-500 font-medium py-12" x-show="cart.length === 0" x-cloak>
                <i class="fa-solid fa-cart-shopping text-3xl mb-3"></i>
                <span>Keranjang belanja masih kosong.</span>
            </div>
        </div>

        <!-- Calculations & Checkout Bar (flex-shrink-0) -->
        <div class="p-6 bg-slate-950/80 border-t border-slate-850 border-slate-800 space-y-4 flex-shrink-0">
            <div class="space-y-2 text-sm font-semibold text-slate-400">
                <!-- Subtotal -->
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="text-slate-200" x-text="formatRupiah(cartSubtotal())"></span>
                </div>
                
                <!-- Tax -->
                <div class="flex justify-between">
                    <span>Pajak (PPN <span x-text="taxPercentage"></span>%)</span>
                    <span class="text-slate-200" x-text="formatRupiah(cartTax())"></span>
                </div>

                <!-- Transaction Discount Input -->
                <div class="flex items-center justify-between py-1">
                    <span>Diskon Transaksi</span>
                    <div class="relative w-32">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-500 text-xs font-bold">
                            Rp
                        </div>
                        <input type="number" x-model.number="totalDiscount"
                               class="block w-full pl-8 pr-2 py-1 bg-slate-800 border border-slate-700 rounded-lg text-xs font-bold text-slate-200 focus:outline-none focus:ring-1 focus:ring-primary-500 text-right">
                    </div>
                </div>

                <!-- Grand Total -->
                <div class="flex justify-between text-base font-extrabold text-white border-t border-slate-800 pt-3">
                    <span>Total Bayar</span>
                    <span class="text-primary-400 text-lg" x-text="formatRupiah(cartTotal())"></span>
                </div>
            </div>

            <!-- Pay button -->
            <button type="button" @click="openPaymentDrawer()"
                    :disabled="cart.length === 0"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-2xl shadow-lg shadow-primary-500/20 text-base font-bold text-white bg-primary-600 hover:bg-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                Bayar Transaksi <i class="fa-solid fa-arrow-right ml-2 mt-1"></i>
            </button>
        </div>

    </div>

    <!-- Payment Modal / Drawer (Alpine.js) -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
         x-show="paymentDrawerOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
         
        <div class="relative bg-slate-900 text-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-850 border-slate-800"
             @click.away="paymentDrawerOpen = false">
             
            <!-- Header -->
            <div class="px-6 py-5 bg-slate-950 border-b border-slate-800 flex items-center justify-between">
                <h3 class="font-bold text-lg flex items-center"><i class="fa-solid fa-wallet text-primary-500 mr-2.5"></i> Pembayaran Kasir</h3>
                <button type="button" @click="paymentDrawerOpen = false" class="text-slate-400 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Payment Form -->
            <div class="p-6 space-y-6">
                <!-- Grand Total Display -->
                <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800 flex justify-between items-center">
                    <span class="text-slate-400 text-sm font-bold uppercase">Total Tagihan</span>
                    <span class="text-2xl font-extrabold text-primary-400" x-text="formatRupiah(cartTotal())"></span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Payment Method selector -->
                    <div>
                        <label class="block text-xs font-bold text-slate-450 text-slate-400 uppercase">Metode Pembayaran</label>
                        <select x-model="paymentMethod" 
                                class="block w-full mt-1.5 px-3 py-2.5 bg-slate-850 bg-slate-800 border border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 text-slate-200 transition-all font-semibold uppercase">
                            <option value="cash">TUNAI (CASH)</option>
                            <option value="transfer">TRANSFER BANK</option>
                            <option value="qris">QRIS (E-WALLET)</option>
                        </select>
                    </div>

                    <!-- Amount Paid -->
                    <div>
                        <label class="block text-xs font-bold text-slate-450 text-slate-400 uppercase">Jumlah Bayar (Tunai)</label>
                        <div class="mt-1.5 relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 text-sm font-semibold">
                                Rp
                            </div>
                            <input type="number" x-model.number="amountPaid"
                                   class="block w-full pl-9 pr-3 py-2.5 bg-slate-850 bg-slate-850 bg-slate-800 border border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 text-slate-100 font-extrabold"
                                   placeholder="0">
                        </div>
                    </div>
                </div>

                <!-- Cash quick options -->
                <div class="space-y-2" x-show="paymentMethod === 'cash'">
                    <label class="block text-xs font-bold text-slate-400 uppercase">Uang Pas / Cepat</label>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="amountPaid = cartTotal()" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs font-bold transition-all">Uang Pas</button>
                        <button type="button" @click="amountPaid = 10000" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs font-bold transition-all">Rp 10k</button>
                        <button type="button" @click="amountPaid = 20000" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs font-bold transition-all">Rp 20k</button>
                        <button type="button" @click="amountPaid = 50000" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs font-bold transition-all">Rp 50k</button>
                        <button type="button" @click="amountPaid = 100000" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs font-bold transition-all">Rp 100k</button>
                    </div>
                </div>

                <!-- Calculated Change Display -->
                <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800 flex justify-between items-center"
                     :class="calculatedChange() < 0 ? 'border-rose-500/20 bg-rose-950/10' : ''">
                    <span class="text-slate-400 text-sm font-bold uppercase" x-text="calculatedChange() >= 0 ? 'Kembalian' : 'Kekurangan'">Kembalian</span>
                    <span class="text-xl font-extrabold" 
                          :class="calculatedChange() >= 0 ? 'text-emerald-400' : 'text-rose-400'"
                          x-text="formatRupiah(Math.abs(calculatedChange()))"></span>
                </div>

                <div>
                    <label for="checkout_notes" class="block text-xs font-bold text-slate-400 uppercase">Catatan Transaksi (Opsional)</label>
                    <textarea id="checkout_notes" x-model="checkoutNotes" rows="2"
                              class="block w-full mt-1.5 px-3 py-2 bg-slate-850 bg-slate-800 border border-slate-700 rounded-xl text-sm placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 text-slate-200"
                              placeholder="Keterangan meja, take-away, dll"></textarea>
                </div>

                <!-- Action buttons -->
                <div class="pt-4 border-t border-slate-800 flex space-x-3">
                    <button type="button" @click="paymentDrawerOpen = false" class="bg-slate-800 hover:bg-slate-700 text-slate-200 px-4 py-3 rounded-xl text-sm font-semibold transition-all flex-1 text-center">
                        Kembali
                    </button>
                    <button type="button" @click="submitCheckout()"
                            :disabled="calculatedChange() < 0 || loading"
                            class="bg-primary-600 hover:bg-primary-500 disabled:opacity-50 text-white px-4 py-3 rounded-xl text-sm font-bold shadow-lg shadow-primary-600/20 transition-all flex-1 inline-flex items-center justify-center space-x-2">
                        <template x-if="loading">
                            <i class="fa-solid fa-spinner animate-spin text-sm"></i>
                        </template>
                        <span x-text="loading ? 'Memproses...' : 'Selesaikan Transaksi'">Selesaikan Transaksi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function posApp() {
        return {
            products: @json($products),
            categories: @json($categories),
            customers: @json($customers),
            taxPercentage: {{ $taxPercentage }},
            
            searchQuery: '',
            activeCategory: null,
            
            cart: [],
            customerId: '',
            totalDiscount: 0,
            
            paymentMethod: 'cash',
            amountPaid: 0,
            paymentDrawerOpen: false,
            checkoutNotes: '',
            loading: false,

            init() {
                // watch searchQuery for barcode scanner input (uniqueness match)
                this.$watch('searchQuery', (val) => {
                    if (val && val.trim()) {
                        const exactMatch = this.products.find(p => p.sku.toLowerCase() === val.trim().toLowerCase());
                        if (exactMatch) {
                            this.addToCart(exactMatch);
                            this.searchQuery = '';
                            
                            // Visual cue with SweetAlert
                            Swal.fire({
                                icon: 'success',
                                title: 'Barcode Terdeteksi',
                                text: exactMatch.name + ' ditambahkan ke keranjang',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    }
                });
            },

            filteredProducts() {
                return this.products.filter(p => {
                    // Match category
                    const catMatch = this.activeCategory === null || p.category_id === this.activeCategory;
                    
                    // Match search query
                    const query = this.searchQuery.toLowerCase();
                    const searchMatch = !query || 
                                        p.name.toLowerCase().includes(query) || 
                                        p.sku.toLowerCase().includes(query);
                                        
                    return catMatch && searchMatch;
                });
            },

            addToCart(product) {
                // Check stock
                const existing = this.cart.find(item => item.product_id === product.id);
                const currentQtyInCart = existing ? existing.qty : 0;

                if (product.stock <= currentQtyInCart) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stok Terbatas',
                        text: 'Stok ' + product.name + ' tidak mencukupi.',
                        confirmButtonColor: '#0ea5e9'
                    });
                    return;
                }

                if (existing) {
                    existing.qty++;
                } else {
                    this.cart.push({
                        product_id: product.id,
                        name: product.name,
                        sku: product.sku,
                        price: parseFloat(product.price),
                        qty: 1,
                        discount: 0
                    });
                }
            },

            removeFromCart(productId) {
                this.cart = this.cart.filter(item => item.product_id !== productId);
            },

            incrementQty(item) {
                const product = this.products.find(p => p.id === item.product_id);
                if (product && product.stock > item.qty) {
                    item.qty++;
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stok Terbatas',
                        text: 'Stok tidak mencukupi.',
                        confirmButtonColor: '#0ea5e9'
                    });
                }
            },

            decrementQty(item) {
                if (item.qty > 1) {
                    item.qty--;
                } else {
                    this.removeFromCart(item.product_id);
                }
            },

            cartSubtotal() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            },

            cartTax() {
                const subtotal = this.cartSubtotal();
                const taxable = Math.max(0, subtotal - this.totalDiscount);
                return (this.taxPercentage / 100) * taxable;
            },

            cartTotal() {
                const subtotal = this.cartSubtotal();
                const taxable = Math.max(0, subtotal - this.totalDiscount);
                return taxable + this.cartTax();
            },

            calculatedChange() {
                return this.amountPaid - this.cartTotal();
            },

            openPaymentDrawer() {
                if (this.cart.length === 0) return;
                this.amountPaid = this.cartTotal(); // Default to exact amount
                this.paymentDrawerOpen = true;
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
            },

            submitCheckout() {
                if (this.calculatedChange() < 0) return;
                this.loading = true;

                const payload = {
                    customer_id: this.customerId ? parseInt(this.customerId) : null,
                    payment_method: this.paymentMethod,
                    amount_paid: this.amountPaid,
                    discount: this.totalDiscount,
                    notes: this.checkoutNotes,
                    items: this.cart.map(item => ({
                        product_id: item.product_id,
                        qty: item.qty,
                        discount: item.discount
                    }))
                };

                fetch("{{ route('kasir.transactions.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(res => {
                    this.loading = false;
                    
                    if (res.status === 200 && res.body.success) {
                        this.paymentDrawerOpen = false;
                        
                        // Show checkout success modal with Print Receipt option
                        Swal.fire({
                            icon: 'success',
                            title: 'Transaksi Berhasil',
                            text: 'Pembayaran sukses, invoice ' + res.body.transaction.invoice_number,
                            showCancelButton: true,
                            confirmButtonText: '<i class="fa-solid fa-print"></i> Cetak Struk',
                            cancelButtonText: 'Transaksi Baru',
                            confirmButtonColor: '#0ea5e9',
                            cancelButtonColor: '#475569'
                        }).then((result) => {
                            // Deduct local product stock immediately in view
                            this.cart.forEach(cartItem => {
                                const product = this.products.find(p => p.id === cartItem.product_id);
                                if (product) {
                                    product.stock -= cartItem.qty;
                                }
                            });
                            
                            // Reset cart
                            this.cart = [];
                            this.customerId = '';
                            this.totalDiscount = 0;
                            this.checkoutNotes = '';
                            
                            if (result.isConfirmed) {
                                // Open printing tab
                                window.open(res.body.print_url, '_blank');
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Checkout',
                            text: res.body.message || 'Terjadi kesalahan sistem.',
                            confirmButtonColor: '#0ea5e9'
                        });
                    }
                })
                .catch(err => {
                    this.loading = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan Sistem',
                        text: 'Gagal terhubung ke server. Silakan coba lagi.',
                        confirmButtonColor: '#0ea5e9'
                    });
                });
            }
        };
    }
</script>
@endsection
