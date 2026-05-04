import { useState, useEffect } from 'react'
import { Container, Form, Button, Card, Alert, Row, Col, Spinner } from 'react-bootstrap'
import { Smartphone, CheckCircle2 } from 'lucide-react'
import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { z } from 'zod'

const otpSchema = z.object({
  otp_code: z.string()
    .regex(/^\d{4}$/, 'Enter 4-digit OTP')
})

const OtpVerify = () => {
  const [otp, setOtp] = useState('')
  const [showOtp, setShowOtp] = useState(false)
  const [sending, setSending] = useState(true)
  const [verified, setVerified] = useState(false)

  const { register, handleSubmit, formState: { errors }, setValue, watch } = useForm({
    resolver: zodResolver(otpSchema)
  })

  const otpValue = watch('otp_code')

  // Simulate OTP sending (3-5s delay)
  useEffect(() => {
    const timer = setTimeout(() => {
      setOtp('1234') // Demo OTP
      setShowOtp(true)
      setSending(false)
    }, Math.random() * 2000 + 3000)

    return () => clearTimeout(timer)
  }, [])

  const onSubmit = async (data) => {
    if (data.otp_code === otp) {
      setVerified(true)
      // Redirect to PHP tracking (preserves session)
      setTimeout(() => {
        window.location.href = '/pages/order_tracking.php'
      }, 1500)
    } else {
      alert('Invalid OTP')
    }
  }

  if (verified) {
    return (
      <Container className="py-5 text-center">
        <Card className="mx-auto" style={{maxWidth: '500px'}}>
          <Card.Body className="p-5">
            <CheckCircle2 size={64} className="text-success mb-4" />
            <h3 className="mb-3">OTP Verified!</h3>
            <p>Redirecting to order tracking...</p>
            <Spinner animation="border" />
          </Card.Body>
        </Card>
      </Container>
    )
  }

  return (
    <Container className="py-5 d-flex align-items-center min-vh-100">
      <Card className="mx-auto shadow-lg" style={{maxWidth: '450px', width: '100%'}}>
        <Card.Body className="p-5 text-center">
          <Smartphone size={64} className="text-primary mb-4" />
          <h2 className="mb-3">OTP Verification</h2>
          <p className="text-muted mb-4">Enter the 4-digit code sent to your mobile</p>

          {sending && (
            <Alert variant="info" className="text-center">
              <Spinner size="sm" className="me-2" />
              Sending OTP...
            </Alert>
          )}

          {showOtp && !sending && (
            <Alert variant="success" className="mb-4">
              <div className="fw-bold fs-4 mb-2">{otp}</div>
              <small>Demo OTP (****1234)</small>
            </Alert>
          )}

          <Form onSubmit={handleSubmit(onSubmit)}>
            <Form.Group className="mb-4">
              <Form.Control
                type="text"
                className={`text-center fs-1 fw-bold py-4 ${errors.otp_code ? 'is-invalid' : ''}`}
                placeholder="----"
                maxLength={4}
                {...register('otp_code')}
                autoFocus
                onChange={(e) => {
                  setValue('otp_code', e.target.value.replace(/[^0-9]/g, ''))
                }}
              />
              {errors.otp_code && (
                <Form.Control.Feedback type="invalid" className="d-block">
                  {errors.otp_code.message}
                </Form.Control.Feedback>
              )}
            </Form.Group>

            <Button type="submit" className="w-100 py-3 fs-5 fw-bold" variant="primary">
              Verify OTP & Track Order
            </Button>
          </Form>

          <div className="mt-4">
            <small className="text-muted">
              Didn't receive? <a href="#" onClick={() => window.location.reload()}>Resend OTP</a>
            </small>
          </div>
        </Card.Body>
      </Card>
    </Container>
  )
}

export default OtpVerify

