import { Routes } from '@angular/router';
import { Home } from './pages/home/home';
import { Products } from './pages/products/products';
import { ProductDetails } from './pages/product-details/product-details';
import { Cart } from './pages/cart/cart';
import { Checkout } from './pages/checkout/checkout';
import { MyOrders } from './pages/my-orders/my-orders';
import { OrderDetails } from './pages/order-details/order-details';
import { CustomerLogin } from './pages/customer-login/customer-login';
import { CustomerRegister } from './pages/customer-register/customer-register';
export const routes: Routes = [
  {
    path: '',
    component: Home
  },
  {
    path: 'products',
    component: Products
  },
  {
    path: 'product/:slug',
    component: ProductDetails
  },
  {
    path: 'cart',
    component: Cart
  },
  {
    path: 'checkout',
    component: Checkout
  },
  {
    path: 'my-orders',
    component: MyOrders
  },
  {
    path: 'order-details/:id',
    component: OrderDetails
  },
  {
    path: 'login',
    component: CustomerLogin
  },
  {
    path: 'register',
    component: CustomerRegister
  }
];