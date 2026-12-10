
import { Component, OnInit } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { CommonModule } from '@angular/common';
import { Cart as CartService } from '../../services/cart';

@Component({
  selector: 'app-order-details',
  standalone: true,
  imports: [CommonModule, RouterLink],
  templateUrl: './order-details.html',
  styleUrl: './order-details.scss'
})
export class OrderDetails implements OnInit {

  order: any = null;
  loading = true;
  errorMessage = '';

  constructor(
    private route: ActivatedRoute,
    private cartService: CartService
  ) {}

  ngOnInit(): void {
    const id = Number(this.route.snapshot.paramMap.get('id'));

    if (id) {
      this.loadOrder(id);
    } else {
      this.errorMessage = 'Invalid order ID.';
      this.loading = false;
    }
  }

  loadOrder(id: number): void {
    this.cartService.getOrderById(id).subscribe({
      next: (response) => {
        this.order = response.data;
        this.loading = false;
      },
      error: (error) => {
        console.error('Order details error:', error);
        this.errorMessage =
          error.error?.message || 'Unable to load order details.';
        this.loading = false;
      }
    });
  }

  getItemPrice(item: any): number {
    return Number(item.price) * Number(item.quantity);
  }
  get shippingLabel(): string {
  return Number(this.order?.shipping_charge) === 0
    ? 'Free'
    : `₹${this.order?.shipping_charge}`;
}
}
