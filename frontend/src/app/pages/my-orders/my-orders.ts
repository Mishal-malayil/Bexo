
import { Component, OnInit } from '@angular/core';
import { RouterLink } from '@angular/router';
import { Cart as CartService } from '../../services/cart';
import { CommonModule } from '@angular/common';
@Component({
  selector: 'app-my-orders',
  standalone: true,
  imports: [RouterLink, CommonModule],
  templateUrl: './my-orders.html',
  styleUrl: './my-orders.scss'
})
export class MyOrders implements OnInit {

  orders: any[] = [];
  loading = true;
  errorMessage = '';

  constructor(private cartService: CartService) {}

  ngOnInit(): void {
    this.loadOrders();
  }

  loadOrders(): void {
    this.loading = true;

    this.cartService.getOrders().subscribe({
      next: (response) => {
        this.orders = response.data || [];
        this.loading = false;
      },
      error: (error) => {
        console.error('Orders loading error:', error);
        this.errorMessage = 'Unable to load your orders.';
        this.loading = false;
      }
    });
  }

  getOrderStatusClass(status: string): string {
    switch (status?.toLowerCase()) {
      case 'delivered':
        return 'status-delivered';
      case 'shipped':
        return 'status-shipped';
      case 'processing':
        return 'status-processing';
      case 'cancelled':
        return 'status-cancelled';
      default:
        return 'status-pending';
    }
  }
}
