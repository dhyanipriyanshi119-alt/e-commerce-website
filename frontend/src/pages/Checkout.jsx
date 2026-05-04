import { useState } from 'react'
import { Container, Form, Button, Row, Col, Card, Alert, Badge } from 'react-bootstrap'
import { CreditCard, MapPin, Phone, Truck } from 'lucide-react'
import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { z } from 'zod'
import { useCartStore } from '../store/cartStore'
import { Link } from 'react-router-dom'

const checkoutSchema = z.object({
  name: z.string().min(2, 'Name is required'),
  mobile: z.string().regex(/^\d{10}$/, 'Enter valid 10-digit mobile'),
  address: z.string().min(10, 'Address too short'),
  notes: z.string().optional()
})

const Checkout = () => {
  const { cartCount } = useCartStore()
  const [submitting, setSubmitting] = useState(false)
  const [paymentMethod, setPaymentMethod] = useState('cod')

  const { register, handleSubmit, formState: { errors }, reset } = useForm({
    resolver: zodResolver(checkoutSchema)
  })

  const onSubmit = async (data) => {
    setSubmitting(true)
    try {
      const formData = new FormData()
      formData.append('name', data.name)
      formData.append('mobile', data.mobile)
      formData.append('address', data.address)
      formData.append('notes', data.notes || '')
      formData.append('payment_method', paymentMethod)

      // POST to PHP order.php (preserves session)
      const response = await fetch('/pages/order.php', {
        method: 'POST',
        body: formData
      })

      if (response.redirected) {
        // PHP redirects to process_order.php → OTP
        window.location.href = response.url
      } else {
        alert('Order placed! Check OTP page.')
        reset()
      }
    } catch (error) {
      alert('Checkout failed. Please try again.')
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <Container className="py-5">
      <Row className="justify-content-center">
        <Col md={8} lg={10}>
          <Card className="shadow-lg border-0">
            <Card.Header className="bg-white border-0 pb-0">
              <div className="text-center mb-4">
                <h2 className="mb-1">
                  <Truck size={32} className="text-primary me-2" />
                  Checkout
                </h2>
                <Badge bg="success">{cartCount} Items</Badge>
              </div>
            </Card.Header>

            <Card.Body className="p-0">
              <Row>
                {/* Contact & Address */}
                <Col md={7}>
                  <div className="p-4 border-end">
                    <h5 className="mb-4">
                      <MapPin size={20} className="me-2" />
                      Delivery Details
                    </h5>

                    <Form onSubmit={handleSubmit(onSubmit)}>
                      <Row>
                        <Col md={6}>
                          <Form.Group className="mb-3">
                            <Form.Label>Full Name *</Form.Label>
                            <Form.Control 
                              {...register('name')}
                              placeholder="John Doe"
                              isInvalid={!!errors.name}
                            />
                            {errors.name && <Form.Control.Feedback type="invalid">{errors.name.message}</Form.Control.Feedback>}
                          </Form.Group>
                        </Col>
                        <Col md={6}>
                          <Form.Group className="mb-3">
                            <Form.Label>Mobile Number *</Form.Label>
                            <Form.Control 
                              {...register('mobile')}
                              placeholder="1234567890"
                              isInvalid={!!errors.mobile}
                            />
                            {errors.mobile && <Form.Control.Feedback type="invalid">{errors.mobile.message}</Form.Control.Feedback>}
                          </Form.Group>
                        </Col>
                      </Row>

                      <Form.Group className="mb-4">
                        <Form.Label>Delivery Address *</Form.Label>
                        <Form.Control 
                          as="textarea"
                          rows={4}
                          {...register('address')}
                          placeholder="123 Main St, City, State 12345"
                          isInvalid={!!errors.address}
                        />
                        {errors.address && <Form.Control.Feedback type="invalid">{errors.address.message}</Form.Control.Feedback>}
                      </Form.Group>

                      <Form.Group className="mb-4">
                        <Form.Label>Order Notes (Optional)</Form.Label>
                        <Form.Control 
                          as="textarea"
                          rows={2}
                          {...register('notes')}
                          placeholder="Any special instructions?"
                        />
                      </Form.Group>
                    </Form>
                  </div>
                </Col>

                {/* Payment & Summary */}
                <Col md={5}>
                  <div className="p-4">
                    <h5 className="mb-4">
                      <CreditCard size={20} className="me-2" />
                      Payment Method
                    </h5>

                    <div className="d-flex gap-2 mb-4">
                      <Button
                        variant={paymentMethod === 'cod' ? 'primary' : 'outline-primary'}
                        className="flex-fill p-3 rounded-3"
                        onClick={() => setPaymentMethod('cod')}
                      >
                        <div className="text-start">
                          <div className="fw-bold mb-1">💵 Cash on Delivery</div>
                          <small className="text-muted">Pay when delivered</small>
                        </div>
                      </Button>
                    </div>

                    <Card className="sticky-top" style={{top: '20px'}}>
                      <Card.Body>
                        <h6 className="mb-3">Order Summary</h6>
                        <div className="d-flex justify-content-between mb-2">
                          <span>Subtotal ({cartCount} items)</span>
                          <span>₹90</span>
                        </div>
                        <div className="d-flex justify-content-between mb-3">
                          <span>Shipping</span>
                          <span className="text-success">FREE</span>
                        </div>
                        <hr />
                        <div className="d-flex justify-content-between mb-4 fs-5 fw-bold text-success">
                          <span>Total</span>
                          <span>₹90</span>
                        </div>

                        <Button 
                          type="submit" 
                          onClick={handleSubmit(onSubmit)}
                          size="lg" 
                          className="w-100 mb-3 fw-bold"
                          disabled={submitting || cartCount === 0}
                        >
                          {submitting ? 'Processing...' : `Place Order - ₹90`}
                        </Button>

                        <Link to="/cart" className="btn btn-outline-secondary w-100">
                          ← Back to Cart
                        </Link>
                      </Card.Body>
                    </Card>
                  </div>
                </Col>
              </Row>
            </Card.Body>
          </Card>
        </Col>
      </Row>
    </Container>
  )
}

export default Checkout

