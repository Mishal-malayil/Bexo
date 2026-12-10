import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class Cart {

  private apiUrl = 'http://127.0.0.1:8000/api/cart';

  constructor(private http: HttpClient) {}

  private getHeaders(): HttpHeaders {
    const token = localStorage.getItem('admin_token');

    return new HttpHeaders({
      Authorization: `Bearer ${token}`,
      Accept: 'application/json'
    });
  }

  getCart(): Observable<any> {
    return this.http.get(this.apiUrl, {
      headers: this.getHeaders()
    });
  }

  addToCart(
    productId: number,
    variantId: number | null,
    quantity: number
  ): Observable<any> {
    return this.http.post(
      this.apiUrl,
      {
        product_id: productId,
        product_variant_id: variantId,
        quantity: quantity
      },
      { headers: this.getHeaders() }
    );
  }

  updateCartItem(id: number, quantity: number): Observable<any> {
    return this.http.put(
      `${this.apiUrl}/${id}`,
      { quantity },
      { headers: this.getHeaders() }
    );
  }

  removeCartItem(id: number): Observable<any> {
    return this.http.delete(
      `${this.apiUrl}/${id}`,
      { headers: this.getHeaders() }
    );
  }
  placeOrder(orderData: any): Observable<any> {
  return this.http.post(
    'http://127.0.0.1:8000/api/orders',
    orderData,
    { headers: this.getHeaders() }
  );
}
getOrders(): Observable<any> {
  return this.http.get(
    'http://127.0.0.1:8000/api/orders',
    { headers: this.getHeaders() }
  );
}
getOrderById(id: number): Observable<any> {
  return this.http.get(
    `http://127.0.0.1:8000/api/orders/${id}`,
    { headers: this.getHeaders() }
  );
}
}