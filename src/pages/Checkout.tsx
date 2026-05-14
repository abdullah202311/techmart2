import React, { useState } from 'react';
import { motion } from 'framer-motion';
import { Link } from 'react-router-dom';
import { ArrowLeft, CheckCircle } from 'lucide-react';
import { useCart } from '../components/CartContext';
import { formatCurrency } from '../utils/currency';

export const Checkout = () => {
  const { items = [], cartTotal, clearCart } = useCart();

  const [isProcessing, setIsProcessing] = useState(false);
  const [isComplete, setIsComplete] = useState(false);

  const shippingCost = cartTotal > 100 ? 0 : 15;
  const tax = cartTotal * 0.08;
  const finalTotal = cartTotal + shippingCost + tax;

  const [formData, setFormData] = useState({
    email: '',
    firstName: '',
    lastName: '',
    address: '',
    city: '',
    zipCode: '',
    cardName: '',
    cardNumber: '',
    expiryDate: '',
    cvv: ''
  });

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();

    try {
      setIsProcessing(true);

      const response = await fetch(
        'http://localhost/techmart/backend/create_order.php',
        {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            customer: {
              email: formData.email,
              first_name: formData.firstName,
              last_name: formData.lastName,
              address: formData.address,
              city: formData.city,
              zip_code: formData.zipCode
            },
            subtotal: cartTotal,
            shipping: shippingCost,
            tax,
            total: finalTotal,
            items: items.map(item => ({
              product_id: item.id,
              product_name: item.name,
              brand: item.brand,
              color: item.selectedColor,
              quantity: item.quantity,
              price: item.price,
              image: item.image
            }))
          })
        }
      );

      const data = await response.json();

      if (!data.success) throw new Error(data.message);

      setIsComplete(true);
      clearCart();

    } catch (error) {
      console.error(error);
      alert("Failed to place order");

    } finally {
      setIsProcessing(false);
    }
  };

  //  SUCCESS PAGE 
  if (isComplete) {
    return (
      <motion.div className="min-h-screen flex items-center justify-center bg-slate-100">
        <div className="bg-white p-10 rounded-2xl shadow-lg text-center">
          <CheckCircle className="text-green-500 mx-auto mb-4" size={50} />
          <h2 className="text-2xl font-bold">Order Confirmed!</h2>
          <p className="text-slate-500 mt-2">Thank you for your purchase.</p>

          <Link
            to="/shop"
            className="inline-block mt-6 bg-blue-600 text-white px-6 py-3 rounded-lg"
          >
            Continue Shopping
          </Link>
        </div>
      </motion.div>
    );
  }

  //  EMPTY CART 
  if (!items.length) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <h2 className="text-xl font-semibold">Your cart is empty</h2>
          <Link className="text-blue-600 mt-2 block" to="/shop">
            Start Shopping
          </Link>
        </div>
      </div>
    );
  }

  //  MAIN UI 
  return (
    <motion.div className="min-h-screen bg-slate-100 py-10">
      <div className="max-w-6xl mx-auto px-4">

        {/* BACK */}
        <Link to="/cart" className="flex items-center gap-2 mb-6 text-slate-700">
          <ArrowLeft size={20} />
          Back to Cart
        </Link>

        <form onSubmit={handleSubmit} className="grid lg:grid-cols-2 gap-10">

          {/* LEFT FORM */}
          <div className="bg-white p-10 rounded-3xl shadow-xl space-y-6">

  <h2 className="text-3xl font-bold text-slate-900">
    Billing Details
  </h2>

  <div className="grid grid-cols-2 gap-5">
    <input
      className="checkout-input col-span-2"
      name="email"
      placeholder="Email Address"
      onChange={handleInputChange}
    />

    <input
      className="checkout-input"
      name="firstName"
      placeholder="First Name"
      onChange={handleInputChange}
    />

    <input
      className="checkout-input"
      name="lastName"
      placeholder="Last Name"
      onChange={handleInputChange}
    />

    <input
      className="checkout-input col-span-2"
      name="address"
      placeholder="Street Address"
      onChange={handleInputChange}
    />

    <input
      className="checkout-input"
      name="city"
      placeholder="City"
      onChange={handleInputChange}
    />

    <input
      className="checkout-input"
      name="zipCode"
      placeholder="ZIP Code"
      onChange={handleInputChange}
    />
  </div>

  <h2 className="text-3xl font-bold text-slate-900 pt-4">
    Payment
  </h2>

  <div className="space-y-5">

    <input
      className="checkout-input"
      name="cardName"
      placeholder="Cardholder Name"
      onChange={handleInputChange}
    />

    <input
      className="checkout-input"
      name="cardNumber"
      placeholder="1234 5678 9012 3456"
      onChange={handleInputChange}
    />

    <div className="grid grid-cols-2 gap-5">
      <input
        className="checkout-input"
        name="expiryDate"
        placeholder="MM/YY"
        onChange={handleInputChange}
      />

      <input
        className="checkout-input"
        name="cvv"
        placeholder="CVV"
        onChange={handleInputChange}
      />
    </div>

  </div>

</div>

          {/* RIGHT SUMMARY */}
          <div className="bg-white p-8 rounded-2xl shadow">

            <h2 className="text-2xl font-bold mb-6">Order Summary</h2>

            <div className="space-y-3">
              {items.map(item => (
                <div key={item.id} className="flex justify-between">
                  <span>{item.name} × {item.quantity}</span>
                  <span>{formatCurrency(item.price * item.quantity)}</span>
                </div>
              ))}
            </div>

            <hr className="my-6" />

            <p>Subtotal: {formatCurrency(cartTotal)}</p>
            <p>Shipping: {formatCurrency(shippingCost)}</p>
            <p>Tax: {formatCurrency(tax)}</p>

            <h3 className="text-xl font-bold mt-4 text-blue-600">
              Total: {formatCurrency(finalTotal)}
            </h3>

            <button
              type="submit"
              disabled={isProcessing}
              className="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-semibold"
            >
              {isProcessing ? "Processing..." : "Place Order"}
            </button>

          </div>

        </form>
      </div>
    </motion.div>
  );
};