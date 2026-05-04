import { useEffect, useState } from 'react'
import { Container, Table, Button, Row, Col, Badge, Card, Alert } from 'react-bootstrap'
import { useCartStore } from '../store/cartStore'
import { Trash2, Minus, Plus, ShoppingBag } from 'lucide-react'
import axios from 'axios'

const Cart = () => {
  const { cartCount, setCartCount, clearCart } = useCartStore()
  const [cartItems, setCartItems] = useState([])
  const [loading, setLoading] = useState(true)
  const [total, setTotal] = useState(0)

  const fetchCartData = async () => {
    // PHP cart is session-based, so we redirect to show actual cart
    // For demo, simulate cart items
    setLoading(false)
    return
  }

  const updateQuantity = (index, newQty) => {
    // Would POST to PHP cart.php?update=X&qty=Y
    console.log('Update qty:', index, newQty)
  }

  const removeItem = (index) => {
    // Redirect: /pages/cart.php?remove=${index}
    window.location.href = `/pages/cart.php?remove=${index}`
  }

  useEffect(() => {
    fetchCartData()
  }, [])

  return (
    <Container className="py-5">
      <Row>
        <Col md={8}>
          <Card className="shadow-sm">
            <Card.Header className="bg-white border-0">
              <div className="d-flex justify-content-between align-items-center">
                <div>
                  <h2 className="mb-0">
                    <ShoppingBag size={28} className="me-2" />
                    Shopping Cart
                  </h2>
                  <Badge bg="success">{cartCount} items</Badge>
                </div>
                {cartCount > 0 && (
                  <Button variant="outline-danger" onClick={clearCart}>
                    Clear Cart
                  </Button>
                )}
              </div>
            </Card.Header>

            {loading ? (
              <div className="text-center py-5">
                Loading cart...
              </div>
            ) : cartCount === 0 ? (
              <Alert variant="info" className="text-center">
                <ShoppingBag size={48} className="mb-3 mx-auto" />
                <h4>Your cart is empty</h4>
                <Button as="a" href="/" variant="primary" size="lg">
                  Start Shopping
                </Button>
              </Alert>
            ) : (
              <Table responsive className="mb-0">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  {[1,2,3].map((item, idx) => (
                    <tr key={idx}>
                      <td>
                        <div className="d-flex">
                          <img 
                            src="/images/summer/tshirt1.png" 
                            style={{width: '60px', height: '60px', objectFit: 'cover', borderRadius: '8px'}}
                          />
                          <div className="ms-3">
                            <div className="fw-semibold">Summer T-Shirt</div>
                            <small className="text-muted">Summer</small>
                          </div>
                        </div>
                      </td>
                      <td>₹20</td>
                      <td>
                        <div className="d-flex align-items-center">
                          <Button 
                            size="sm" 
                            variant="outline-secondary" 
                            onClick={() => updateQuantity(idx, 1)}
                          >
                            <Minus size={16} />
                          </Button>
                          <span className="px-3 py-1 fw-bold">2</span>
                          <Button 
                            size="sm" 
                            variant="outline-secondary"
                            onClick={() => updateQuantity(idx, 3)}
                          >
                            <Plus size={16} />
                          </Button>
                        </div>
                      </td>
                      <td className="fw-bold text-success">₹40</td>
                      <td>
                        <Button 
                          variant="danger" 
                          size="sm"
                          onClick={() => removeItem(idx)}
                        >
                          <Trash2 size={16} />
                        </Button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </Table>
            )}
          </Card>
        </Col>

        <Col md={4}>
          <Card className="sticky-top" style={{top: '20px'}}>
            <Card.Body>
              <h4 className="mb-3">Order Summary</h4>
              <div className="d-flex justify-content-between mb-3">
                <span>Subtotal ({cartCount} items):</span>
                <span>₹90</span>
              </div>
              <div className="d-flex justify-content-between mb-3">
                <span>Shipping:</span>
                <span className="text-success">FREE</span>
              </div>
              <hr />
              <div className="d-flex justify-content-between mb-4 fs-4 fw-bold">
                <span>Total:</span>
                <span className="text-success">₹90</span>
              </div>
              <Button as={Link} to="/checkout" size="lg" className="w-100 mb-3">
                Proceed to Checkout
              </Button>
              <Button as="a" href="/" variant="outline-primary" className="w-100">
                Continue Shopping
              </Button>
            </Card.Body>
          </Card>
        </Col>
      </Row>
    </Container>
  )
}

export default Cart

