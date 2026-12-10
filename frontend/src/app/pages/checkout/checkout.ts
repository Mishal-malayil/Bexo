import { Component, OnInit } from '@angular/core';
import { Router, RouterLink } from '@angular/router';
import { Cart as CartService } from '../../services/cart';
import { FormsModule } from '@angular/forms';

@Component({
  selector: 'app-checkout',
  standalone: true,
  imports: [RouterLink, FormsModule],
  templateUrl: './checkout.html',
  styleUrl: './checkout.scss'
})
export class Checkout implements OnInit {

  cartItems: any[] = [];
  total = 0;
  loading = true;
  placingOrder = false;
  errorMessage = '';

  customer = {
    name: '',
    phone: '',
    address: '',
    district: '',
    state: 'Kerala',
    pincode: ''
  };

  constructor(
    private cartService: CartService,
    private router: Router
  ) {}

  ngOnInit(): void {
    this.loadCart();
  }

  loadCart(): void {
    this.cartService.getCart().subscribe({
      next: (response) => {
        this.cartItems = response.data.items;
        this.total = Number(response.total);
        this.loading = false;
      },
      error: () => {
        this.errorMessage = 'Unable to load your cart.';
        this.loading = false;
      }
    });
  }

  getItemPrice(item: any): number {
    return Number(item.product.price) * item.quantity;
  }

  placeOrder(): void {
    if (this.cartItems.length === 0) {
      this.errorMessage = 'Your cart is empty.';
      return;
    }

    this.placingOrder = true;
    this.errorMessage = '';

    const orderData = {
      customer_name: this.customer.name,
      phone: this.customer.phone,
      address: this.customer.address,
      city: this.customer.district,
      state: this.customer.state,
      pincode: this.customer.pincode
    };

    this.cartService.placeOrder(orderData).subscribe({
      next: (response) => {
        alert('Order placed successfully!');

        console.log('Order Details:', response.data);

        this.placingOrder = false;
        this.router.navigate(['/']);
      },
      error: (error) => {
        console.error('Order error:', error);

        this.errorMessage =
          error.error?.message || 'Unable to place your order.';

        this.placingOrder = false;
      }
    });
  }
}
